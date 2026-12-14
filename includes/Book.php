<?php
require_once __DIR__ . '/Model.php';

/**
 * Βιβλία του καταλόγου. Κάθε γραμμή του πίνακα books είναι ΕΝΑ αντίτυπο.
 *
 * Η διαθεσιμότητα δεν αποθηκεύεται σε στήλη: υπολογίζεται κάθε φορά από
 * τις κρατήσεις και τους δανεισμούς, ώστε να είναι πάντα συγχρονισμένη.
 * Ένα βιβλίο ΔΕΝ είναι διαθέσιμο αν έχει ενεργή κράτηση ή δανεισμό
 * που δεν έχει επιστραφεί.
 */
class Book extends Model
{
    /**
     * Κομμάτι SQL που βγάζει 1 αν το βιβλίο b είναι διαθέσιμο, αλλιώς 0.
     * Το χρησιμοποιούν όλα τα ερωτήματα, ώστε ο κανόνας να γράφεται μία φορά.
     */
    const AVAILABLE_SQL = "(NOT EXISTS (SELECT 1 FROM reservations r
                                         WHERE r.book_id = b.book_id AND r.status = 'active')
                            AND NOT EXISTS (SELECT 1 FROM loans l
                                            WHERE l.book_id = b.book_id AND l.return_date IS NULL))";

    /**
     * Επιστρέφει τα βιβλία του καταλόγου, με αναζήτηση και φίλτρο κατηγορίας.
     *
     * @param string $search     Κείμενο για τίτλο, συγγραφέα ή ISBN ('' = όλα)
     * @param int    $categoryId Κατηγορία (0 = όλες)
     * @return array Βιβλία με category_name και is_available (1/0)
     */
    public function all($search = '', $categoryId = 0)
    {
        $like = '%' . $search . '%';

        return $this->select(
            "SELECT b.*, c.category_name, " . self::AVAILABLE_SQL . " AS is_available
               FROM books b
               JOIN categories c ON c.category_id = b.category_id
              WHERE (b.title LIKE ? OR b.author LIKE ? OR b.isbn LIKE ?)
                AND (? = 0 OR b.category_id = ?)
              ORDER BY b.title, b.book_id",
            'sssii', $like, $like, $like, $categoryId, $categoryId
        );
    }

    /**
     * Βρίσκει ένα βιβλίο με βάση το id του.
     *
     * @param int $bookId
     * @return array|null Το βιβλίο, ή null αν δεν υπάρχει
     */
    public function find($bookId)
    {
        return $this->selectOne(
            "SELECT b.*, c.category_name, " . self::AVAILABLE_SQL . " AS is_available
               FROM books b
               JOIN categories c ON c.category_id = b.category_id
              WHERE b.book_id = ?",
            'i', $bookId
        );
    }

    /**
     * Ελέγχει αν ένα βιβλίο είναι διαθέσιμο για κράτηση.
     *
     * @param int $bookId
     * @return bool
     */
    public function isAvailable($bookId)
    {
        $book = $this->find($bookId);
        return $book !== null && (int) $book['is_available'] === 1;
    }

    /**
     * Προσθέτει νέο βιβλίο (ένα αντίτυπο).
     *
     * @param array $data Κλειδιά: title, author, publisher, isbn, category_id,
     *                    description (προαιρετικό), cover_image (προαιρετικό)
     * @return int Το id του νέου βιβλίου
     */
    public function create($data)
    {
        $this->execute(
            "INSERT INTO books (title, author, publisher, isbn, category_id, description, cover_image)
             VALUES (?, ?, ?, ?, ?, ?, ?)",
            'ssssiss',
            $data['title'], $data['author'], $data['publisher'], $data['isbn'],
            $data['category_id'], $data['description'], $data['cover_image']
        );

        return $this->lastId();
    }

    /**
     * Αλλάζει τα στοιχεία ενός βιβλίου.
     *
     * @param int   $bookId
     * @param array $data Ίδια κλειδιά με τη create()
     * @return void
     */
    public function update($bookId, $data)
    {
        $this->execute(
            "UPDATE books
                SET title = ?, author = ?, publisher = ?, isbn = ?, category_id = ?,
                    description = ?, cover_image = ?
              WHERE book_id = ?",
            'ssssissi',
            $data['title'], $data['author'], $data['publisher'], $data['isbn'],
            $data['category_id'], $data['description'], $data['cover_image'], $bookId
        );
    }

    /**
     * Ελέγχει αν το βιβλίο έχει κρατήσεις ή δανεισμούς (τωρινούς ή παλιούς).
     * Τότε δεν διαγράφεται, για να μη χαθεί το ιστορικό των μελών.
     *
     * @param int $bookId
     * @return bool
     */
    public function hasHistory($bookId)
    {
        $row = $this->selectOne(
            "SELECT (SELECT COUNT(*) FROM reservations WHERE book_id = ?)
                  + (SELECT COUNT(*) FROM loans WHERE book_id = ?) AS total",
            'ii', $bookId, $bookId
        );

        return (int) $row['total'] > 0;
    }

    /**
     * Διαγράφει ένα βιβλίο, μόνο αν δεν έχει ιστορικό.
     *
     * @param int $bookId
     * @return bool true αν διαγράφηκε, false αν έχει κρατήσεις/δανεισμούς
     */
    public function delete($bookId)
    {
        if ($this->hasHistory($bookId)) {
            return false;
        }

        return $this->execute("DELETE FROM books WHERE book_id = ?", 'i', $bookId) === 1;
    }

    /**
     * Επιστρέφει όλες τις κατηγορίες (για τα φίλτρα και τη φόρμα βιβλίου).
     *
     * @return array
     */
    public function categories()
    {
        return $this->select("SELECT category_id, category_name FROM categories ORDER BY category_name");
    }

    /**
     * Μετράει τα βιβλία του καταλόγου και πόσα είναι διαθέσιμα.
     *
     * @return array Κλειδιά: total, available
     */
    public function counts()
    {
        return $this->selectOne(
            "SELECT COUNT(*) AS total, COALESCE(SUM(" . self::AVAILABLE_SQL . "), 0) AS available
               FROM books b"
        );
    }
}
