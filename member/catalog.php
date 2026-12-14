<?php
// Κατάλογος βιβλίων για τα μέλη: αναζήτηση, διαθεσιμότητα, κράτηση
$base = '../';
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../includes/Book.php';
require_once '../includes/Reservation.php';
requireRole(ROLE_MEMBER, $base);   // μόνο για μέλη

$books        = new Book($conn);
$reservations = new Reservation($conn);
$userId       = $_SESSION['user_id'];

// Τα φίλτρα κρατιούνται και μετά την κράτηση (για να μη χάνει ο χρήστης την αναζήτησή του)
$search        = trim($_GET['q'] ?? '');
$categoryId    = (int) ($_GET['category'] ?? 0);
$onlyAvailable = isset($_GET['available']);
$filters       = http_build_query(array_filter([
    'q' => $search, 'category' => $categoryId ?: null, 'available' => $onlyAvailable ? 1 : null,
]));

// ----- Κράτηση (POST) -----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $result = $reservations->createByIsbn($userId, trim($_POST['isbn'] ?? ''));
    setFlash($result['ok'] ? 'success' : 'danger', $result['message']);

    header('Location: catalog.php' . ($filters !== '' ? '?' . $filters : ''));
    exit;
}

$list       = $books->catalog($search, $categoryId, $onlyAvailable);
$categories = $books->categories();
$myTitles   = $reservations->userTitles($userId);   // τίτλοι που ήδη έχει κρατήσει/δανειστεί

$pageTitle    = 'Κατάλογος βιβλίων';
$activePage   = 'dashboard';
$isDashboard  = true;        // κάτω μπάρα στο κινητό
$dashPage     = 'catalog';
$extraScripts = ['js/confirm.js'];
include '../includes/header.php';
?>

<section class="section dash-home">
    <div class="container">
        <p class="eyebrow"><?= roleName() ?></p>
        <h1 class="mb-3">Κατάλογος</h1>

        <?php include '../includes/flash.php'; ?>

        <!-- Αναζήτηση, κατηγορία, μόνο διαθέσιμα -->
        <form method="get" action="catalog.php" class="search-bar mb-2">
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="search" name="q" class="form-control" placeholder="Τίτλος, συγγραφέας ή ISBN"
                       value="<?= htmlspecialchars($search) ?>" aria-label="Αναζήτηση">
            </div>
            <select name="category" class="form-select" aria-label="Κατηγορία" onchange="this.form.submit()">
                <option value="0">Όλες οι κατηγορίες</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= $category['category_id'] ?>" <?= $categoryId === (int) $category['category_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($category['category_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-outline-secondary">Αναζήτηση</button>
            <div class="form-check form-switch available-switch">
                <input class="form-check-input" type="checkbox" role="switch" id="available" name="available" value="1"
                       <?= $onlyAvailable ? 'checked' : '' ?> onchange="this.form.submit()">
                <label class="form-check-label" for="available">Μόνο διαθέσιμα</label>
            </div>
        </form>

        <p class="text-muted small mb-2">
            <?= count($list) ?> <?= count($list) === 1 ? 'τίτλος' : 'τίτλοι' ?>
            <?php if ($filters !== ''): ?>
                · <a href="catalog.php">Καθαρισμός φίλτρων</a>
            <?php endif; ?>
        </p>

        <?php if (empty($list)): ?>
            <div class="empty-state">
                <i class="bi bi-search"></i>
                <p class="mb-0">Δεν βρέθηκαν βιβλία. Δοκίμασε άλλη αναζήτηση ή άλλη κατηγορία.</p>
            </div>
        <?php else: ?>
            <div class="book-list catalog-list">
                <?php foreach ($list as $book): ?>
                    <?php
                    $available = (int) $book['available_copies'];
                    $hasIt     = in_array($book['isbn'], $myTitles, true);
                    ?>
                    <div class="book-row">
                        <?php include '../includes/book-cover.php'; ?>
                        <div class="book-info">
                            <strong><?= htmlspecialchars($book['title']) ?></strong>
                            <span><?= htmlspecialchars($book['author']) ?> · <?= htmlspecialchars($book['publisher']) ?></span>
                            <span class="book-meta"><?= htmlspecialchars($book['category_name']) ?></span>

                            <span class="avail-badge <?= $available > 0 ? 'avail-yes' : 'avail-no' ?>">
                                <?= $available > 0
                                    ? $available . ' από ' . $book['copies'] . ' διαθέσιμ' . ($available === 1 ? 'ο' : 'α')
                                    : 'Μη διαθέσιμο' ?>
                            </span>

                            <?php if (!empty($book['description'])): ?>
                                <!-- Η περιγραφή ανοίγει με ένα πάτημα -->
                                <details class="book-details">
                                    <summary>Περιγραφή</summary>
                                    <p><?= nl2br(htmlspecialchars($book['description'])) ?></p>
                                </details>
                            <?php endif; ?>

                            <div class="mt-2">
                                <?php if ($hasIt): ?>
                                    <span class="has-it"><i class="bi bi-check-circle-fill me-1"></i>Το έχεις ήδη κρατήσει ή δανειστεί</span>
                                <?php elseif ($available > 0): ?>
                                    <form method="post" action="catalog.php<?= $filters !== '' ? '?' . $filters : '' ?>"
                                          data-confirm="Κράτηση του «<?= htmlspecialchars($book['title']) ?>»;">
                                        <?= csrfField() ?>
                                        <input type="hidden" name="isbn" value="<?= htmlspecialchars($book['isbn']) ?>">
                                        <button type="submit" class="btn btn-accent btn-reserve">
                                            <i class="bi bi-bookmark-plus me-1"></i>Κράτηση
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <button type="button" class="btn btn-reserve btn-disabled" disabled>
                                        <i class="bi bi-hourglass-split me-1"></i>Όλα τα αντίτυπα είναι δεσμευμένα
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
