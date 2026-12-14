<?php
// Σύνδεση με τη βάση δεδομένων

// Ώρα Ελλάδας για την PHP (ημερομηνίες κρατήσεων/δανεισμών)
date_default_timezone_set('Europe/Athens');
$host   = 'localhost';
$user   = 'root';
$pass   = '';
$dbname = 'library_db';

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die('Σφάλμα σύνδεσης με τη βάση: ' . mysqli_connect_error());
}

mysqli_set_charset($conn, 'utf8mb4');

// Ίδια ώρα και για τη MySQL (CURDATE, NOW), ώστε PHP και βάση να συμφωνούν.
// Το date('P') δίνει τη διαφορά από την UTC, π.χ. +02:00 (χειμώνας) ή +03:00 (καλοκαίρι)
mysqli_query($conn, "SET time_zone = '" . date('P') . "'");
