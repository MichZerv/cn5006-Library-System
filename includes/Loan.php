<?php
require_once __DIR__ . '/Model.php';

/**
 * Δανεισμοί βιβλίων.
 *
 * Δεν υπάρχει στήλη «κατάσταση»: ένας δανεισμός είναι ενεργός όσο
 * το return_date είναι κενό (NULL), και έχει καθυστερήσει αν επιπλέον
 * έχει περάσει το due_date.
 */
class Loan extends Model
{
    /** Πόσες μέρες διαρκεί ένας δανεισμός */
    const LOAN_DAYS = 14;

    /**
     * Καταχωρίζει δανεισμό από μια ενεργή κράτηση (βιβλιοθηκονόμος).
     *
     * Σε ένα transaction: φτιάχνει τον δανεισμό (με λήξη σε LOAN_DAYS μέρες)
     * και αλλάζει την κράτηση σε 'completed'. Ή γίνονται και τα δύο ή κανένα.
     *
     * @param int $reservationId
     * @return array Κλειδιά: ok (bool), message (string)
     */
    public function createFromReservation($reservationId)
    {
        mysqli_begin_transaction($this->conn);
        try {
            $reservation = $this->selectOne(
                "SELECT * FROM reservations WHERE reservation_id = ? AND status = 'active' FOR UPDATE",
                'i', $reservationId
            );

            if ($reservation === null) {
                mysqli_rollback($this->conn);
                return ['ok' => false, 'message' => 'Η κράτηση δεν είναι πλέον ενεργή.'];
            }

            $this->execute(
                "INSERT INTO loans (reservation_id, user_id, book_id, loan_date, due_date)
                 VALUES (?, ?, ?, CURDATE(), DATE_ADD(CURDATE(), INTERVAL ? DAY))",
                'iiii', $reservationId, $reservation['user_id'], $reservation['book_id'], self::LOAN_DAYS
            );
            $this->execute(
                "UPDATE reservations SET status = 'completed' WHERE reservation_id = ?",
                'i', $reservationId
            );
            mysqli_commit($this->conn);

            return ['ok' => true, 'message' => 'Ο δανεισμός καταχωρίστηκε.'];
        } catch (mysqli_sql_exception $e) {
            mysqli_rollback($this->conn);
            return ['ok' => false, 'message' => 'Κάτι πήγε στραβά. Δοκίμασε ξανά.'];
        }
    }

    /**
     * Καταχωρίζει την επιστροφή ενός βιβλίου (σημερινή ημερομηνία).
     * Από αυτή τη στιγμή το βιβλίο ξαναγίνεται διαθέσιμο στον κατάλογο.
     *
     * @param int $loanId
     * @return bool true αν καταχωρίστηκε (false αν είχε ήδη επιστραφεί)
     */
    public function markReturned($loanId)
    {
        $changed = $this->execute(
            "UPDATE loans SET return_date = CURDATE() WHERE loan_id = ? AND return_date IS NULL",
            'i', $loanId
        );

        return $changed === 1;
    }

    /**
     * Ενεργοί δανεισμοί ενός μέλους, πρώτα αυτοί που λήγουν νωρίτερα.
     *
     * @param int $userId
     * @return array Με τίτλο βιβλίου, days_left (αρνητικό = καθυστέρηση)
     */
    public function activeForUser($userId)
    {
        return $this->select(
            "SELECT l.*, b.title, b.author, DATEDIFF(l.due_date, CURDATE()) AS days_left
               FROM loans l
               JOIN books b ON b.book_id = l.book_id
              WHERE l.user_id = ? AND l.return_date IS NULL
              ORDER BY l.due_date",
            'i', $userId
        );
    }

    /**
     * Ιστορικό: οι δανεισμοί του μέλους που έχουν επιστραφεί.
     *
     * @param int $userId
     * @return array Οι πιο πρόσφατοι πρώτα
     */
    public function historyForUser($userId)
    {
        return $this->select(
            "SELECT l.*, b.title, b.author
               FROM loans l
               JOIN books b ON b.book_id = l.book_id
              WHERE l.user_id = ? AND l.return_date IS NOT NULL
              ORDER BY l.return_date DESC, l.loan_id DESC",
            'i', $userId
        );
    }

    /**
     * Όλοι οι ενεργοί δανεισμοί (για τον βιβλιοθηκονόμο).
     *
     * @return array Με στοιχεία βιβλίου, μέλους και days_left
     */
    public function activeAll()
    {
        return $this->select(
            "SELECT l.*, b.title, b.author, b.isbn,
                    u.username, u.first_name, u.last_name, u.phone,
                    DATEDIFF(l.due_date, CURDATE()) AS days_left
               FROM loans l
               JOIN books b ON b.book_id = l.book_id
               JOIN users u ON u.user_id = l.user_id
              WHERE l.return_date IS NULL
              ORDER BY l.due_date"
        );
    }

    /**
     * Μετράει ενεργούς δανεισμούς και καθυστερήσεις (όλων, ή ενός μέλους).
     *
     * @param int $userId 0 = όλων των μελών
     * @return array Κλειδιά: active, overdue
     */
    public function counts($userId = 0)
    {
        $row = $this->selectOne(
            "SELECT COUNT(*) AS active,
                    COALESCE(SUM(due_date < CURDATE()), 0) AS overdue
               FROM loans
              WHERE return_date IS NULL AND (? = 0 OR user_id = ?)",
            'ii', $userId, $userId
        );

        return ['active' => (int) $row['active'], 'overdue' => (int) $row['overdue']];
    }
}
