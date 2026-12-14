<?php
// Placeholder: η λειτουργία θα υλοποιηθεί στο Μέρος Β'
$base = '../';
require_once '../includes/auth.php';
requireRole(ROLE_MEMBER, $base);   // μόνο για μέλη

$pageTitle  = 'Οι κρατήσεις μου';
$activePage  = 'dashboard';
$isDashboard = true;        // κάτω μπάρα στο κινητό
$dashPage    = 'reservations';
include '../includes/header.php';
?>

<section class="section">
    <div class="container">
        <p class="eyebrow"><?= roleName() ?></p>
        <h1>Οι κρατήσεις μου</h1>
        <p>Η σελίδα αυτή θα υλοποιηθεί στο Μέρος Β' της εργασίας.</p>
        <a href="../dashboard.php" class="btn btn-accent">Επιστροφή στο Dashboard</a>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
