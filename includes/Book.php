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
     * Κατάλογος για τα μέλη: ΜΙΑ γραμμή ανά τίτλο (τα αντίτυπα με το ίδιο ISBN
     * ενώνονται), με το πλήθος των αντιτύπων και πόσα είναι διαθέσιμα.
     *
     * @param string $search        Κείμενο για τίτλο, συγγραφέα ή ISBN ('' = όλα)
     * @param int    $categoryId    Κατηγορία (0 = όλες)
     * @param bool   $onlyAvailable true = μόνο τίτλοι με τουλάχιστον ένα διαθέσιμο αντίτυπο
     * @return array Κλειδιά: isbn, title, author, publisher, description, cover_image,
     *               category_name, copies, available_copies
     */
    public function catalog($search = '', $categoryId = 0, $onlyAvailable = false)
    {
        $like = '%' . $search . '%';

        return $this->select(
            "SELECT b.isbn, b.title, b.author, b.publisher, c.category_name,
                    MAX(b.description) AS description, MAX(b.cover_image) AS cover_image,
                    COUNT(*) AS copies,
                    SUM(" . self::AVAILABLE_SQL . ") AS available_copies
               FROM books b
               JOIN categories c ON c.category_id = b.category_id
              WHERE (b.title LIKE ? OR b.author LIKE ? OR b.isbn LIKE ?)
                AND (? = 0 OR b.category_id = ?)
              GROUP BY b.isbn, b.title, b.author, b.publisher, c.category_name
             HAVING (? = 0 OR available_copies > 0)
              ORDER BY b.title",
            'sssiii', $like, $like, $like, $categoryId, $categoryId, (int) $onlyAvailable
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

    /** Φάκελος των εξωφύλλων, μέσα στο pictures */
    const COVER_DIR = __DIR__ . '/../pictures/covers/';

    /** Επιτρεπτοί τύποι εικόνας εξωφύλλου (τύπος => κατάληξη αρχείου) */
    const COVER_TYPES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

    /** Μέγιστο μέγεθος εξωφύλλου: 2 MB */
    const COVER_MAX_BYTES = 2 * 1024 * 1024;

    /**
     * Ελέγχει τα στοιχεία της φόρμας βιβλίου (ο ίδιος έλεγχος για προσθήκη και επεξεργασία).
     *
     * @param array $data Τα πεδία της φόρμας (title, author, publisher, isbn, category_id)
     * @return array Λίστα με μηνύματα λάθους (κενή αν όλα είναι σωστά)
     */
    public function validate($data)
    {
        $errors = [];

        if ($data['title'] === '' || $data['author'] === '' || $data['publisher'] === '') {
            $errors[] = 'Συμπλήρωσε τίτλο, συγγραφέα και εκδόσεις.';
        }
        if (mb_strlen($data['title']) > 200 || mb_strlen($data['author']) > 150 || mb_strlen($data['publisher']) > 100) {
            $errors[] = 'Κάποιο πεδίο είναι πολύ μεγάλο.';
        }

        // ISBN: χωρίς παύλες/κενά πρέπει να έχει 10 ή 13 ψηφία (το ISBN-10 μπορεί να τελειώνει σε X)
        $digits = str_replace(['-', ' '], '', $data['isbn']);
        if (!preg_match('/^(\d{13}|\d{9}[\dX])$/i', $digits)) {
            $errors[] = 'Το ISBN πρέπει να έχει 10 ή 13 ψηφία (π.χ. 978-960-03-1234-5).';
        }

        $validCategory = false;
        foreach ($this->categories() as $category) {
            if ((int) $category['category_id'] === (int) $data['category_id']) {
                $validCategory = true;
            }
        }
        if (!$validCategory) {
            $errors[] = 'Επίλεξε κατηγορία.';
        }

        return $errors;
    }

    /**
     * Αποθηκεύει την εικόνα εξωφύλλου που ανέβηκε από τη φόρμα.
     * Ελέγχει τον ΠΡΑΓΜΑΤΙΚΟ τύπο του αρχείου (όχι μόνο την κατάληξη)
     * και του δίνει νέο, τυχαίο όνομα.
     *
     * @param array $file Το στοιχείο του $_FILES για το εξώφυλλο
     * @return array Κλειδιά: ok (bool), filename ή message
     */
    public function uploadCover($file)
    {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['ok' => false, 'message' => 'Το εξώφυλλο δεν ανέβηκε. Δοκίμασε ξανά.'];
        }
        if ($file['size'] > self::COVER_MAX_BYTES) {
            return ['ok' => false, 'message' => 'Το εξώφυλλο πρέπει να είναι έως 2 MB.'];
        }

        $type = mime_content_type($file['tmp_name']);
        if (!isset(self::COVER_TYPES[$type])) {
            return ['ok' => false, 'message' => 'Το εξώφυλλο πρέπει να είναι εικόνα JPG, PNG ή WEBP.'];
        }

        if (!is_dir(self::COVER_DIR)) {
            mkdir(self::COVER_DIR, 0755, true);
        }

        $filename = 'cover_' . bin2hex(random_bytes(8)) . '.' . self::COVER_TYPES[$type];
        if (!move_uploaded_file($file['tmp_name'], self::COVER_DIR . $filename)) {
            return ['ok' => false, 'message' => 'Το εξώφυλλο δεν αποθηκεύτηκε.'];
        }

        return ['ok' => true, 'filename' => $filename];
    }

    /**
     * Σβήνει ένα αρχείο εξωφύλλου, αν δεν το χρησιμοποιεί πια κανένα βιβλίο
     * (τα αντίτυπα του ίδιου βιβλίου μοιράζονται το ίδιο εξώφυλλο).
     *
     * @param string|null $filename
     * @return void
     */
    public function deleteCoverIfUnused($filename)
    {
        if (empty($filename)) {
            return;
        }

        $row = $this->selectOne("SELECT COUNT(*) AS total FROM books WHERE cover_image = ?", 's', $filename);
        $path = self::COVER_DIR . basename($filename);

        if ((int) $row['total'] === 0 && is_file($path)) {
            unlink($path);
        }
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
