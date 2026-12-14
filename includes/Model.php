<?php
/**
 * Βασική κλάση για όλες τις κλάσεις που μιλάνε με τη βάση δεδομένων.
 *
 * Κρατάει τη σύνδεση ($conn) και έχει έτοιμες μεθόδους για prepared
 * statements, ώστε οι κλάσεις Book, Reservation και Loan να μην
 * επαναλαμβάνουν τον ίδιο κώδικα (κληρονομικότητα + επαναχρησιμοποίηση).
 */
abstract class Model
{
    /** @var mysqli Η σύνδεση με τη βάση (από το includes/db.php) */
    protected $conn;

    /**
     * @param mysqli $conn Η σύνδεση με τη βάση δεδομένων
     */
    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    /**
     * Εκτελεί ένα SELECT και επιστρέφει όλες τις γραμμές.
     *
     * @param string $sql       Το ερώτημα, με ? στη θέση των τιμών
     * @param string $types     Οι τύποι των τιμών (s = string, i = int), π.χ. 'si'
     * @param mixed  ...$params Οι τιμές για τα ?
     * @return array Λίστα από γραμμές, κάθε γραμμή είναι πίνακας με τα ονόματα των στηλών
     */
    protected function select($sql, $types = '', ...$params)
    {
        $stmt = mysqli_prepare($this->conn, $sql);
        if ($types !== '') {
            mysqli_stmt_bind_param($stmt, $types, ...$params);
        }
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
        mysqli_stmt_close($stmt);

        return $rows;
    }

    /**
     * Εκτελεί ένα SELECT και επιστρέφει μόνο την πρώτη γραμμή.
     *
     * @param string $sql       Το ερώτημα, με ? στη θέση των τιμών
     * @param string $types     Οι τύποι των τιμών
     * @param mixed  ...$params Οι τιμές για τα ?
     * @return array|null Η γραμμή, ή null αν δεν βρέθηκε τίποτα
     */
    protected function selectOne($sql, $types = '', ...$params)
    {
        $rows = $this->select($sql, $types, ...$params);
        return $rows[0] ?? null;
    }

    /**
     * Εκτελεί INSERT, UPDATE ή DELETE.
     *
     * @param string $sql       Το ερώτημα, με ? στη θέση των τιμών
     * @param string $types     Οι τύποι των τιμών
     * @param mixed  ...$params Οι τιμές για τα ?
     * @return int Πόσες γραμμές άλλαξαν
     */
    protected function execute($sql, $types = '', ...$params)
    {
        $stmt = mysqli_prepare($this->conn, $sql);
        if ($types !== '') {
            mysqli_stmt_bind_param($stmt, $types, ...$params);
        }
        mysqli_stmt_execute($stmt);
        $changed = mysqli_stmt_affected_rows($stmt);
        mysqli_stmt_close($stmt);

        return $changed;
    }

    /**
     * Επιστρέφει το id της τελευταίας γραμμής που μπήκε με INSERT.
     *
     * @return int
     */
    protected function lastId()
    {
        return (int) mysqli_insert_id($this->conn);
    }
}
