<?php
// Κρατήσεις μελών: ο βιβλιοθηκονόμος βλέπει ποιος περιμένει ποιο βιβλίο
// και καταχωρίζει τον δανεισμό όταν το μέλος έρθει να το παραλάβει
$base = '../';
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../includes/Reservation.php';
require_once '../includes/Loan.php';
requireRole(ROLE_LIBRARIAN, $base);   // μόνο για βιβλιοθηκονόμους

$reservations = new Reservation($conn);
$loans        = new Loan($conn);

// ----- Καταχώριση δανεισμού από κράτηση (POST) -----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    // Σε ένα transaction: νέος δανεισμός + η κράτηση γίνεται 'completed'
    $result = $loans->createFromReservation((int) ($_POST['reservation_id'] ?? 0));
    setFlash($result['ok'] ? 'success' : 'danger',
        $result['ok'] ? 'Ο δανεισμός καταχωρίστηκε. Επιστροφή σε ' . Loan::LOAN_DAYS . ' μέρες.' : $result['message']);

    header('Location: reservations.php');
    exit;
}

// Αναζήτηση με όνομα μέλους ή τίτλο (φιλτράρουμε τη λίστα των ενεργών κρατήσεων)
$search = trim($_GET['q'] ?? '');
$list   = $reservations->activeAll();
if ($search !== '') {
    $list = array_filter($list, function ($res) use ($search) {
        $text = $res['title'] . ' ' . $res['author'] . ' ' . $res['first_name'] . ' ' . $res['last_name'] . ' ' . $res['username'];
        return mb_stripos($text, $search) !== false;
    });
}

$pageTitle    = 'Κρατήσεις μελών';
$activePage   = 'dashboard';
$isDashboard  = true;        // κάτω μπάρα στο κινητό
$dashPage     = 'reservations';
$extraScripts = ['js/confirm.js'];
include '../includes/header.php';
?>

<section class="section dash-home">
    <div class="container">
        <p class="eyebrow"><?= roleName() ?></p>
        <h1 class="mb-3">Κρατήσεις μελών</h1>

        <?php include '../includes/flash.php'; ?>

        <form method="get" action="reservations.php" class="search-bar search-bar-simple mb-3">
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="search" name="q" class="form-control" placeholder="Όνομα μέλους ή τίτλος"
                       value="<?= htmlspecialchars($search) ?>" aria-label="Αναζήτηση">
            </div>
            <button type="submit" class="btn btn-outline-secondary">Αναζήτηση</button>
        </form>

        <h2 class="dash-subtitle">Περιμένουν παραλαβή <span class="count-pill"><?= count($list) ?></span></h2>

        <?php if (empty($list)): ?>
            <div class="empty-state">
                <i class="bi bi-calendar-check"></i>
                <p class="mb-0"><?= $search !== '' ? 'Δεν βρέθηκαν κρατήσεις με αυτή την αναζήτηση.' : 'Δεν υπάρχουν κρατήσεις που περιμένουν.' ?></p>
            </div>
        <?php else: ?>
            <div class="res-list res-grid">
                <?php foreach ($list as $res): ?>
                    <?php $waitDays = (int) $res['wait_days'];   // υπολογίζεται στη βάση, όπως οι μέρες των δανεισμών ?>
                    <div class="res-item">
                        <div class="res-info">
                            <strong><?= htmlspecialchars($res['title']) ?></strong>
                            <span><?= htmlspecialchars($res['author']) ?> · Αντίτυπο #<?= $res['book_id'] ?></span>
                            <span class="res-member">
                                <i class="bi bi-person me-1"></i><?= htmlspecialchars($res['first_name'] . ' ' . $res['last_name']) ?>
                                · <a href="tel:<?= htmlspecialchars($res['phone']) ?>"><?= htmlspecialchars($res['phone']) ?></a>
                            </span>
                            <small>
                                Κράτηση <?= date('d/m/Y H:i', strtotime($res['reservation_date'])) ?>
                                · <?= $waitDays === 0 ? 'σήμερα' : 'πριν από ' . $waitDays . ($waitDays === 1 ? ' μέρα' : ' μέρες') ?>
                            </small>
                        </div>
                        <form method="post" action="reservations.php" class="w-100"
                              data-confirm="Δανεισμός του «<?= htmlspecialchars($res['title']) ?>» στο μέλος <?= htmlspecialchars($res['first_name'] . ' ' . $res['last_name']) ?>;">
                            <?= csrfField() ?>
                            <input type="hidden" name="reservation_id" value="<?= $res['reservation_id'] ?>">
                            <button type="submit" class="btn btn-accent btn-action w-100">
                                <i class="bi bi-box-arrow-up-right me-1"></i>Καταχώριση δανεισμού
                            </button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
