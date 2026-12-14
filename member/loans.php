<?php
// Οι δανεισμοί του μέλους: τι έχει τώρα (με ημερομηνία επιστροφής) και το ιστορικό του
$base = '../';
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../includes/Loan.php';
requireRole(ROLE_MEMBER, $base);   // μόνο για μέλη

$loans   = new Loan($conn);
$userId  = $_SESSION['user_id'];
$active  = $loans->activeForUser($userId);
$history = $loans->historyForUser($userId);

$pageTitle   = 'Οι δανεισμοί μου';
$activePage  = 'dashboard';
$isDashboard = true;        // κάτω μπάρα στο κινητό
$dashPage    = 'loans';
include '../includes/header.php';
?>

<section class="section dash-home">
    <div class="container">
        <p class="eyebrow"><?= roleName() ?></p>
        <h1 class="mb-3">Οι δανεισμοί μου</h1>

        <!-- Ενεργοί δανεισμοί, με μπάρα προόδου μέχρι την ημερομηνία επιστροφής -->
        <h2 class="dash-subtitle">Τώρα <span class="count-pill"><?= count($active) ?></span></h2>

        <?php if (empty($active)): ?>
            <div class="empty-state mb-4">
                <i class="bi bi-book"></i>
                <p class="mb-2">Δεν έχεις δανειστεί κάποιο βιβλίο αυτή τη στιγμή.</p>
                <a href="catalog.php" class="btn btn-accent">Δες τον κατάλογο</a>
            </div>
        <?php else: ?>
            <p class="text-muted small">Ο δανεισμός διαρκεί <?= Loan::LOAN_DAYS ?> μέρες. Φέρε το βιβλίο στη βιβλιοθήκη μέχρι την ημερομηνία επιστροφής.</p>
            <div class="loan-list mb-4">
                <?php $showMember = false; ?>
                <?php foreach ($active as $loan): ?>
                    <?php include '../includes/loan-item.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Ιστορικό: όσα έχει επιστρέψει -->
        <h2 class="dash-subtitle">Ιστορικό <span class="count-pill count-pill-grey"><?= count($history) ?></span></h2>

        <?php if (empty($history)): ?>
            <p class="text-muted">Εδώ θα εμφανίζονται τα βιβλία που έχεις επιστρέψει.</p>
        <?php else: ?>
            <div class="res-list">
                <?php foreach ($history as $loan): ?>
                    <div class="res-item res-old">
                        <div class="res-info">
                            <strong><?= htmlspecialchars($loan['title']) ?></strong>
                            <span><?= htmlspecialchars($loan['author']) ?></span>
                            <small>
                                <?= date('d/m/Y', strtotime($loan['loan_date'])) ?> – <?= date('d/m/Y', strtotime($loan['return_date'])) ?>
                            </small>
                        </div>
                        <span class="status-pill <?= $loan['was_late'] ? 'status-late' : 'status-done' ?>">
                            <?= $loan['was_late'] ? 'Με καθυστέρηση' : 'Επιστράφηκε' ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
