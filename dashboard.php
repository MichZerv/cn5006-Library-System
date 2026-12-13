<?php
require_once 'includes/auth.php';

// Μόνο για συνδεδεμένους χρήστες
requireLogin();

// Το μενού κάθε ρόλου: [τίτλος, εικονίδιο, σελίδα]
if ($_SESSION['role_id'] === ROLE_LIBRARIAN) {
    $menu = [
        ['Διαχείριση βιβλίων', 'bi-journal-plus',  'librarian/books.php'],
        ['Κρατήσεις',          'bi-calendar-check', 'librarian/reservations.php'],
        ['Δανεισμοί',          'bi-arrow-left-right', 'librarian/loans.php'],
    ];
} else {
    $menu = [
        ['Κατάλογος βιβλίων',  'bi-search',          'member/catalog.php'],
        ['Οι κρατήσεις μου',   'bi-bookmark-check',  'member/reservations.php'],
        ['Οι δανεισμοί μου',   'bi-clock-history',   'member/loans.php'],
    ];
}

$pageTitle  = 'Dashboard';
$base       = '';
$activePage = 'dashboard';
include 'includes/header.php';
?>

<section class="section">
    <div class="container">

        <p class="eyebrow"><?= roleName() ?></p>
        <h1 class="mb-4">Καλώς ήρθες, <?= htmlspecialchars($_SESSION['username']) ?>!</h1>

        <div class="row g-4">
            <?php foreach ($menu as $item): ?>
                <div class="col-md-4">
                    <a href="<?= $item[2] ?>" class="dash-card">
                        <i class="bi <?= $item[1] ?>"></i>
                        <span><?= $item[0] ?></span>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>

<?php include 'includes/footer.php'; ?>
