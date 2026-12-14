<?php
// Placeholder: η λειτουργία θα υλοποιηθεί στο Μέρος Β'
$base = '../';
require_once '../includes/auth.php';
requireRole(ROLE_LIBRARIAN, $base);   // μόνο για βιβλιοθηκονόμους

$pageTitle  = 'Δανεισμοί';
$activePage  = 'dashboard';
$isDashboard = true;        // κάτω μπάρα στο κινητό
$dashPage    = 'loans';
include '../includes/header.php';
?>

<section class="section">
    <div class="container">
        <p class="eyebrow"><?= roleName() ?></p>
        <h1>Δανεισμοί</h1>
        <p>Η σελίδα αυτή θα υλοποιηθεί στο Μέρος Β' της εργασίας.</p>
        <a href="../dashboard.php" class="btn btn-accent">Επιστροφή στο Dashboard</a>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
