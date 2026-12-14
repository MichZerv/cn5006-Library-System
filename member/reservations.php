<?php
// Οι κρατήσεις του μέλους: ενεργές (με ακύρωση) και παλαιότερες
$base = '../';
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../includes/Reservation.php';
requireRole(ROLE_MEMBER, $base);   // μόνο για μέλη

$reservations = new Reservation($conn);
$userId       = $_SESSION['user_id'];

// ----- Ακύρωση (POST) -----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    // Η cancel() ακυρώνει μόνο αν η κράτηση είναι ΔΙΚΗ του μέλους και ακόμα ενεργή
    if ($reservations->cancel((int) ($_POST['reservation_id'] ?? 0), $userId)) {
        setFlash('success', 'Η κράτηση ακυρώθηκε. Το βιβλίο είναι ξανά διαθέσιμο για τους άλλους.');
    } else {
        setFlash('danger', 'Η κράτηση δεν μπορεί να ακυρωθεί (ίσως έχει ήδη γίνει δανεισμός).');
    }

    header('Location: reservations.php');
    exit;
}

// Χωρίζουμε τις ενεργές από τις παλαιότερες
$all     = $reservations->forUser($userId);
$active  = array_filter($all, fn($r) => $r['status'] === 'active');
$history = array_filter($all, fn($r) => $r['status'] !== 'active');

// Πώς εμφανίζεται κάθε κατάσταση: [κείμενο, κλάση CSS]
$statusLabels = [
    'active'    => ['Ενεργή', 'status-active'],
    'completed' => ['Έγινε δανεισμός', 'status-done'],
    'cancelled' => ['Ακυρώθηκε', 'status-cancelled'],
];

$pageTitle    = 'Οι κρατήσεις μου';
$activePage   = 'dashboard';
$isDashboard  = true;        // κάτω μπάρα στο κινητό
$dashPage     = 'reservations';
$extraScripts = ['js/confirm.js'];
include '../includes/header.php';
?>

<section class="section dash-home">
    <div class="container">
        <p class="eyebrow"><?= roleName() ?></p>
        <h1 class="mb-3">Οι κρατήσεις μου</h1>

        <?php include '../includes/flash.php'; ?>

        <!-- Ενεργές κρατήσεις -->
        <h2 class="dash-subtitle">Ενεργές <span class="count-pill"><?= count($active) ?></span></h2>

        <?php if (empty($active)): ?>
            <div class="empty-state mb-4">
                <i class="bi bi-bookmark"></i>
                <p class="mb-2">Δεν έχεις ενεργές κρατήσεις.</p>
                <a href="catalog.php" class="btn btn-accent">Δες τον κατάλογο</a>
            </div>
        <?php else: ?>
            <p class="text-muted small">Πέρνα από τη βιβλιοθήκη να παραλάβεις τα βιβλία σου.</p>
            <div class="res-list mb-4">
                <?php foreach ($active as $res): ?>
                    <div class="res-item">
                        <div class="res-info">
                            <strong><?= htmlspecialchars($res['title']) ?></strong>
                            <span><?= htmlspecialchars($res['author']) ?></span>
                            <small>Κράτηση στις <?= date('d/m/Y H:i', strtotime($res['reservation_date'])) ?></small>
                        </div>
                        <form method="post" action="reservations.php"
                              data-confirm="Να ακυρωθεί η κράτηση του «<?= htmlspecialchars($res['title']) ?>»;">
                            <?= csrfField() ?>
                            <input type="hidden" name="reservation_id" value="<?= $res['reservation_id'] ?>">
                            <button type="submit" class="btn btn-outline-danger btn-cancel">
                                <i class="bi bi-x-lg me-1"></i>Ακύρωση
                            </button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Παλαιότερες κρατήσεις -->
        <?php if (!empty($history)): ?>
            <h2 class="dash-subtitle">Παλαιότερες</h2>
            <div class="res-list">
                <?php foreach ($history as $res): ?>
                    <?php [$label, $class] = $statusLabels[$res['status']]; ?>
                    <div class="res-item res-old">
                        <div class="res-info">
                            <strong><?= htmlspecialchars($res['title']) ?></strong>
                            <span><?= htmlspecialchars($res['author']) ?></span>
                            <small><?= date('d/m/Y', strtotime($res['reservation_date'])) ?></small>
                        </div>
                        <span class="status-pill <?= $class ?>"><?= $label ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
