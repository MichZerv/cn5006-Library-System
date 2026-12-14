<?php
require_once __DIR__ . '/Model.php';
require_once __DIR__ . '/Book.php';

/**
 * Κρατήσεις βιβλίων.
 *
 * Καταστάσεις (status): 'active' (ενεργή), 'cancelled' (ακυρώθηκε),
 * 'completed' (έγινε δανεισμός από αυτή την κράτηση).
 */
class Reservation extends Model
{
    /**
     * Κάνει κράτηση ενός βιβλίου για ένα μέλος.
     *
     * Ο έλεγχος διαθεσιμότητας και η εισαγωγή γίνονται μέσα σε transaction,
     * με κλείδωμα της γραμμής του βιβλίου (FOR UPDATE). Έτσι, αν δύο μέλη
     * πατήσουν «Κράτηση» την ίδια στιγμή, μόνο το ένα θα το πετύχει.
     *
     * @param int $userId Το μέλος
     * @param int $bookId Το βιβλίο
     * @return array Κλειδιά: ok (bool), message (string)
     */
    public function create($userId, $bookId)
    {
        $books = new Book($this->conn);

        mysqli_begin_transaction($this->conn);
        try {
            // Κλειδώνουμε το βιβλίο μέχρι το τέλος του transaction
            $locked = $this->selectOne("SELECT book_id FROM books WHERE book_id = ? FOR UPDATE", 'i', $bookId);

            if ($locked === null) {
                mysqli_rollback($this->conn);
                return ['ok' => false, 'message' => 'Το βιβλίο δεν βρέθηκε.'];
            }
            if (!$books->isAvailable($bookId)) {
                mysqli_rollback($this->conn);
                return ['ok' => false, 'message' => 'Το βιβλίο δεν είναι πλέον διαθέσιμο.'];
            }

            $this->execute(
                "INSERT INTO reservations (user_id, book_id, status) VALUES (?, ?, 'active')",
                'ii', $userId, $bookId
            );
            mysqli_commit($this->conn);

            return ['ok' => true, 'message' => 'Η κράτηση έγινε!'];
        } catch (mysqli_sql_exception $e) {
            mysqli_rollback($this->conn);
            return ['ok' => false, 'message' => 'Κάτι πήγε στραβά. Δοκίμασε ξανά.'];
        }
    }

    /**
     * Κράτηση από τον κατάλογο του μέλους: το μέλος διαλέγει ΤΙΤΛΟ (ISBN)
     * και η εφαρμογή κρατάει όποιο αντίτυπο είναι ελεύθερο.
     *
     * Μέσα σε transaction κλειδώνονται όλα τα αντίτυπα του τίτλου (FOR UPDATE),
     * ώστε δύο μέλη να μην πάρουν ταυτόχρονα το ίδιο τελευταίο αντίτυπο.
     * Ένα μέλος δεν μπορεί να έχει δεύτερη ενεργή κράτηση ή δανεισμό του ίδιου τίτλου.
     *
     * @param int    $userId Το μέλος
     * @param string $isbn   Ο τίτλος (το ISBN του)
     * @return array Κλειδιά: ok (bool), message (string)
     */
    public function createByIsbn($userId, $isbn)
    {
        mysqli_begin_transaction($this->conn);
        try {
            $copies = $this->select(
                "SELECT book_id, title FROM books WHERE isbn = ? ORDER BY book_id FOR UPDATE",
                's', $isbn
            );
            if (empty($copies)) {
                mysqli_rollback($this->conn);
                return ['ok' => false, 'message' => 'Το βιβλίο δεν βρέθηκε.'];
            }
            $title = $copies[0]['title'];

            if ($this->userHasTitle($userId, $isbn)) {
                mysqli_rollback($this->conn);
                return ['ok' => false, 'message' => 'Έχεις ήδη κράτηση ή δανεισμό για το «' . $title . '».'];
            }

            // Πρώτο ελεύθερο αντίτυπο του τίτλου (ίδιος κανόνας διαθεσιμότητας με την κλάση Book)
            $free = $this->selectOne(
                "SELECT b.book_id FROM books b
                  WHERE b.isbn = ? AND " . Book::AVAILABLE_SQL . "
                  ORDER BY b.book_id LIMIT 1",
                's', $isbn
            );
            if ($free === null) {
                mysqli_rollback($this->conn);
                return ['ok' => false, 'message' => 'Δεν υπάρχει πλέον διαθέσιμο αντίτυπο του «' . $title . '».'];
            }

            $this->execute(
                "INSERT INTO reservations (user_id, book_id, status) VALUES (?, ?, 'active')",
                'ii', $userId, $free['book_id']
            );
            mysqli_commit($this->conn);

            return ['ok' => true, 'message' => 'Κράτησες το «' . $title . '». Θα το παραλάβεις από τη βιβλιοθήκη.'];
        } catch (mysqli_sql_exception $e) {
            mysqli_rollback($this->conn);
            return ['ok' => false, 'message' => 'Κάτι πήγε στραβά. Δοκίμασε ξανά.'];
        }
    }

    /**
     * Ελέγχει αν το μέλος έχει ήδη ενεργή κράτηση ή ενεργό δανεισμό ενός τίτλου.
     *
     * @param int    $userId
     * @param string $isbn
     * @return bool
     */
    public function userHasTitle($userId, $isbn)
    {
        $row = $this->selectOne(
            "SELECT (SELECT COUNT(*) FROM reservations r JOIN books b ON b.book_id = r.book_id
                      WHERE r.user_id = ? AND b.isbn = ? AND r.status = 'active')
                  + (SELECT COUNT(*) FROM loans l JOIN books b ON b.book_id = l.book_id
                      WHERE l.user_id = ? AND b.isbn = ? AND l.return_date IS NULL) AS total",
            'isis', $userId, $isbn, $userId, $isbn
        );

        return (int) $row['total'] > 0;
    }

    /**
     * Τα ISBN των τίτλων που το μέλος έχει ήδη κρατήσει ή δανειστεί
     * (για να δείχνει ο κατάλογος «Το έχεις ήδη»).
     *
     * @param int $userId
     * @return array Λίστα από ISBN
     */
    public function userTitles($userId)
    {
        $rows = $this->select(
            "SELECT b.isbn FROM reservations r JOIN books b ON b.book_id = r.book_id
              WHERE r.user_id = ? AND r.status = 'active'
             UNION
             SELECT b.isbn FROM loans l JOIN books b ON b.book_id = l.book_id
              WHERE l.user_id = ? AND l.return_date IS NULL",
            'ii', $userId, $userId
        );

        return array_column($rows, 'isbn');
    }

    /**
     * Ακυρώνει μια ενεργή κράτηση. Ένα μέλος ακυρώνει μόνο τις ΔΙΚΕΣ του.
     *
     * @param int $reservationId
     * @param int $userId Ο ιδιοκτήτης της κράτησης
     * @return bool true αν ακυρώθηκε
     */
    public function cancel($reservationId, $userId)
    {
        $changed = $this->execute(
            "UPDATE reservations SET status = 'cancelled'
              WHERE reservation_id = ? AND user_id = ? AND status = 'active'",
            'ii', $reservationId, $userId
        );

        return $changed === 1;
    }

    /**
     * Όλες οι κρατήσεις ενός μέλους, οι πιο πρόσφατες πρώτα.
     *
     * @param int $userId
     * @return array Με τίτλο και συγγραφέα του βιβλίου
     */
    public function forUser($userId)
    {
        return $this->select(
            "SELECT r.*, b.title, b.author
               FROM reservations r
               JOIN books b ON b.book_id = r.book_id
              WHERE r.user_id = ?
              ORDER BY (r.status = 'active') DESC, r.reservation_date DESC",
            'i', $userId
        );
    }

    /**
     * Όλες οι ενεργές κρατήσεις (για τον βιβλιοθηκονόμο), οι παλαιότερες πρώτα.
     *
     * @return array Με στοιχεία βιβλίου και μέλους
     */
    public function activeAll()
    {
        return $this->select(
            "SELECT r.*, b.title, b.author, b.isbn,
                    u.username, u.first_name, u.last_name, u.phone,
                    DATEDIFF(CURDATE(), DATE(r.reservation_date)) AS wait_days
               FROM reservations r
               JOIN books b ON b.book_id = r.book_id
               JOIN users u ON u.user_id = r.user_id
              WHERE r.status = 'active'
              ORDER BY r.reservation_date"
        );
    }

    /**
     * Πόσες ενεργές κρατήσεις υπάρχουν (όλες, ή ενός μέλους).
     *
     * @param int $userId 0 = όλων των μελών
     * @return int
     */
    public function countActive($userId = 0)
    {
        $row = $this->selectOne(
            "SELECT COUNT(*) AS total FROM reservations
              WHERE status = 'active' AND (? = 0 OR user_id = ?)",
            'ii', $userId, $userId
        );

        return (int) $row['total'];
    }
}
