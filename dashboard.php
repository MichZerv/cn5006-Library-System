<?php
require_once 'includes/auth.php';

// Μόνο για συνδεδεμένους χρήστες
requireLogin();

// Το μενού του ρόλου ορίζεται σε ένα σημείο, στο includes/auth.php
$menu = dashboardMenu();

$pageTitle   = 'Dashboard';
$base        = '';
$activePage  = 'dashboard';
$isDashboard = true;     // δείχνει την κάτω μπάρα στο κινητό
$dashPage    = 'home';   // ενεργό εικονίδιο στην κάτω μπάρα
include 'includes/header.php';
?>

<section class="section">
    <div class="container">

        <p class="eyebrow"><?= roleName() ?></p>
        <h1 class="mb-4">Καλώς ήρθες, <?= htmlspecialchars($_SESSION['username']) ?>!</h1>

        <div class="row g-3 g-md-4">
            <?php foreach ($menu as $item): ?>
                <div class="col-12 col-md-4">
                    <a href="<?= $item['url'] ?>" class="dash-card">
                        <i class="bi <?= $item['icon'] ?>"></i>
                        <span><?= $item['title'] ?></span>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>

<?php include 'includes/footer.php'; ?>
