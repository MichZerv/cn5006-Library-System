<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/Book.php';
require_once 'includes/Reservation.php';
require_once 'includes/Loan.php';

// Μόνο για συνδεδεμένους χρήστες
requireLogin();

$books        = new Book($conn);
$reservations = new Reservation($conn);
$loans        = new Loan($conn);
$isLibrarian  = $_SESSION['role_id'] === ROLE_LIBRARIAN;

// Κάθε κάρτα: [αριθμός, κείμενο, εικονίδιο, χρώμα, σελίδα]
if ($isLibrarian) {
    $loanCounts = $loans->counts();             // όλων των μελών
    $bookCounts = $books->counts();
    $stats = [
        [$reservations->countActive(), 'Κρατήσεις σε αναμονή', 'bi-calendar-check',   'gold',   'librarian/reservations.php'],
        [$loanCounts['active'],        'Ενεργοί δανεισμοί',    'bi-arrow-left-right', 'accent', 'librarian/loans.php'],
        [$loanCounts['overdue'],       'Σε καθυστέρηση',       'bi-exclamation-lg',   'red',    'librarian/loans.php'],
        [(int) $bookCounts['available'], 'Διαθέσιμα από ' . (int) $bookCounts['total'] . ' βιβλία', 'bi-journal-bookmark', 'ink', 'librarian/books.php'],
    ];
    $loanList   = array_slice($loans->activeAll(), 0, 5);   // οι 5 που λήγουν πρώτοι
    $showMember = true;
    $quickLink  = ['librarian/books.php', 'bi-plus-lg', 'Διαχείριση βιβλίων'];
} else {
    $userId     = $_SESSION['user_id'];
    $loanCounts = $loans->counts($userId);      // μόνο του μέλους
    $stats = [
        [$loanCounts['active'],                'Ενεργοί δανεισμοί', 'bi-book',            'accent', 'member/loans.php'],
        [$reservations->countActive($userId),  'Κρατήσεις',         'bi-bookmark-check',  'gold',   'member/reservations.php'],
        [$loanCounts['overdue'],               'Σε καθυστέρηση',    'bi-exclamation-lg',  'red',    'member/loans.php'],
    ];
    $loanList   = $loans->activeForUser($userId);
    $showMember = false;
    $quickLink  = ['member/catalog.php', 'bi-search', 'Αναζήτηση βιβλίου'];
}

$pageTitle    = 'Dashboard';
$base         = '';
$activePage   = 'dashboard';
$isDashboard  = true;     // κάτω μπάρα στο κινητό
$dashPage     = 'home';   // ενεργό εικονίδιο στην κάτω μπάρα
$extraScripts = ['js/dashboard.js'];
include 'includes/header.php';
?>

<section class="section dash-home">
    <div class="container">

        <p class="eyebrow"><?= roleName() ?></p>
        <h1 class="mb-3">Καλώς ήρθες, <?= htmlspecialchars($_SESSION['username']) ?>!</h1>

        <?php if ($loanCounts['overdue'] > 0): ?>
            <!-- Ειδοποίηση: εμφανίζεται μόνο αν υπάρχει καθυστέρηση -->
            <a href="<?= $isLibrarian ? 'librarian/loans.php' : 'member/loans.php' ?>" class="dash-alert">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <span>
                    <?php $late = $loanCounts['overdue']; ?>
                    <?php if ($isLibrarian): ?>
                        <?= $late === 1 ? '1 δανεισμός έχει καθυστερήσει.' : $late . ' δανεισμοί έχουν καθυστερήσει.' ?>
                    <?php else: ?>
                        <?= $late === 1
                            ? 'Έχεις 1 βιβλίο σε καθυστέρηση. Επίστρεψέ το όσο πιο σύντομα γίνεται.'
                            : 'Έχεις ' . $late . ' βιβλία σε καθυστέρηση. Επίστρεψέ τα όσο πιο σύντομα γίνεται.' ?>
                    <?php endif; ?>
                </span>
                <i class="bi bi-chevron-right ms-auto"></i>
            </a>
        <?php endif; ?>

        <!-- Κάρτες με αριθμούς: πατιούνται και πηγαίνουν στη σχετική σελίδα -->
        <div class="row g-2 g-md-3 mb-4">
            <?php foreach ($stats as $stat): ?>
                <div class="<?= $isLibrarian ? 'col-6 col-lg-3' : 'col-4' ?>">
                    <a href="<?= $stat[4] ?>" class="stat-card">
                        <span class="stat-icon stat-<?= $stat[3] ?>"><i class="bi <?= $stat[2] ?>"></i></span>
                        <span class="stat-number" data-count="<?= (int) $stat[0] ?>"><?= (int) $stat[0] ?></span>
                        <span class="stat-label"><?= $stat[1] ?></span>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Γρήγορη ενέργεια -->
        <a href="<?= $quickLink[0] ?>" class="btn btn-accent btn-lg w-100 mb-4 quick-action">
            <i class="bi <?= $quickLink[1] ?> me-2"></i><?= $quickLink[2] ?>
        </a>

        <!-- Δανεισμοί με μπάρα προόδου -->
        <h2 class="dash-subtitle"><?= $isLibrarian ? 'Επιστροφές που πλησιάζουν' : 'Τα βιβλία σου' ?></h2>

        <?php if (empty($loanList)): ?>
            <div class="empty-state">
                <i class="bi bi-book"></i>
                <p class="mb-0">
                    <?= $isLibrarian
                        ? 'Δεν υπάρχουν ενεργοί δανεισμοί αυτή τη στιγμή.'
                        : 'Δεν έχεις δανειστεί κάποιο βιβλίο. Ρίξε μια ματιά στον κατάλογο!' ?>
                </p>
            </div>
        <?php else: ?>
            <div class="loan-list">
                <?php foreach ($loanList as $loan): ?>
                    <?php include 'includes/loan-item.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>
</section>

<?php include 'includes/footer.php'; ?>
