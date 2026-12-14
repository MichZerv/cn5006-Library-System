<?php
// Δανεισμοί: ο βιβλιοθηκονόμος βλέπει τους ενεργούς δανεισμούς και καταχωρίζει επιστροφές
$base = '../';
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../includes/Loan.php';
requireRole(ROLE_LIBRARIAN, $base);   // μόνο για βιβλιοθηκονόμους

$loans = new Loan($conn);

// ----- Καταχώριση επιστροφής (POST) -----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    // Από τη στιγμή που μπαίνει return_date, το βιβλίο ξαναγίνεται διαθέσιμο στον κατάλογο των μελών
    if ($loans->markReturned((int) ($_POST['loan_id'] ?? 0))) {
        setFlash('success', 'Η επιστροφή καταχωρίστηκε. Το βιβλίο είναι ξανά διαθέσιμο στον κατάλογο.');
    } else {
        setFlash('danger', 'Ο δανεισμός έχει ήδη επιστραφεί ή δεν βρέθηκε.');
    }

    header('Location: loans.php' . (isset($_GET['filter']) ? '?filter=overdue' : ''));
    exit;
}

// Φίλτρο: όλοι οι ενεργοί ή μόνο όσοι έχουν καθυστερήσει
$onlyOverdue = ($_GET['filter'] ?? '') === 'overdue';
$active      = $loans->activeAll();
$counts      = $loans->counts();
$list        = $onlyOverdue ? array_filter($active, fn($loan) => (int) $loan['days_left'] < 0) : $active;
$returns     = $loans->recentReturns(5);

$pageTitle    = 'Δανεισμοί';
$activePage   = 'dashboard';
$isDashboard  = true;        // κάτω μπάρα στο κινητό
$dashPage     = 'loans';
$extraScripts = ['js/confirm.js'];
include '../includes/header.php';
?>

<section class="section dash-home">
    <div class="container">
        <p class="eyebrow"><?= roleName() ?></p>
        <h1 class="mb-3">Δανεισμοί</h1>

        <?php include '../includes/flash.php'; ?>

        <!-- Καρτέλες φίλτρου -->
        <div class="tabs mb-3" role="tablist">
            <a href="loans.php" class="tab<?= $onlyOverdue ? '' : ' active' ?>" <?= $onlyOverdue ? '' : 'aria-current="page"' ?>>
                Ενεργοί <span class="count-pill"><?= $counts['active'] ?></span>
            </a>
            <a href="loans.php?filter=overdue" class="tab<?= $onlyOverdue ? ' active' : '' ?>" <?= $onlyOverdue ? 'aria-current="page"' : '' ?>>
                Σε καθυστέρηση <span class="count-pill count-pill-red"><?= $counts['overdue'] ?></span>
            </a>
        </div>

        <?php if (empty($list)): ?>
            <div class="empty-state mb-4">
                <i class="bi bi-check2-circle"></i>
                <p class="mb-0"><?= $onlyOverdue ? 'Κανένας δανεισμός δεν έχει καθυστερήσει.' : 'Δεν υπάρχουν ενεργοί δανεισμοί.' ?></p>
            </div>
        <?php else: ?>
            <div class="loan-list mb-4">
                <?php $showMember = true; $showReturn = true; ?>
                <?php foreach ($list as $loan): ?>
                    <?php include '../includes/loan-item.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Οι τελευταίες επιστροφές: δείχνει ότι η καταχώριση έγινε -->
        <?php if (!empty($returns)): ?>
            <h2 class="dash-subtitle">Πρόσφατες επιστροφές</h2>
            <div class="res-list">
                <?php foreach ($returns as $ret): ?>
                    <div class="res-item res-old">
                        <div class="res-info">
                            <strong><?= htmlspecialchars($ret['title']) ?></strong>
                            <span><i class="bi bi-person me-1"></i><?= htmlspecialchars($ret['first_name'] . ' ' . $ret['last_name']) ?></span>
                            <small>Επιστράφηκε <?= date('d/m/Y', strtotime($ret['return_date'])) ?></small>
                        </div>
                        <span class="status-pill <?= $ret['was_late'] ? 'status-late' : 'status-done' ?>">
                            <?= $ret['was_late'] ? 'Με καθυστέρηση' : 'Εμπρόθεσμα' ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
