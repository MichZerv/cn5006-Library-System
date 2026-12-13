<?php
// Σύνδεση με τη βάση δεδομένων
$host   = 'localhost';
$user   = 'root';
$pass   = '';
$dbname = 'library_db';

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die('Σφάλμα σύνδεσης με τη βάση: ' . mysqli_connect_error());
}

mysqli_set_charset($conn, 'utf8mb4');