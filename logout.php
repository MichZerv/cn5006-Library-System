<?php
/**
 * Αποσύνδεση χρήστη: καταστρέφει το session και επιστρέφει στη δημόσια σελίδα.
 */
require_once 'includes/auth.php';

$_SESSION = [];       // αδειάζουμε όλα τα δεδομένα του session
session_destroy();    // καταστρέφουμε το session

header('Location: index.php');
exit;
