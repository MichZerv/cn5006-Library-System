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
                    u.username, u.first_name, u.last_name, u.phone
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
