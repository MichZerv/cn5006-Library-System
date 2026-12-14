<?php
// Διαχείριση βιβλίων: λίστα με αναζήτηση, διαγραφή
$base = '../';
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../includes/Book.php';
requireRole(ROLE_LIBRARIAN, $base);   // μόνο για βιβλιοθηκονόμους

$books = new Book($conn);

// ----- Διαγραφή βιβλίου (POST από τη λίστα) -----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    verifyCsrf();

    $bookId = (int) ($_POST['book_id'] ?? 0);
    $book   = $books->find($bookId);

    if ($book === null) {
        setFlash('danger', 'Το βιβλίο δεν βρέθηκε.');
    } elseif ($books->delete($bookId)) {
        $books->deleteCoverIfUnused($book['cover_image']);
        setFlash('success', 'Το βιβλίο «' . $book['title'] . '» διαγράφηκε.');
    } else {
        setFlash('danger', 'Το «' . $book['title'] . '» έχει κρατήσεις ή δανεισμούς, γι\' αυτό δεν διαγράφεται.');
    }

    // Post/Redirect/Get: μετά την ενέργεια ξαναφορτώνουμε με GET,
    // ώστε το «ανανέωση» του browser να μην ξαναστείλει τη φόρμα
    header('Location: books.php');
    exit;
}

// ----- Αναζήτηση και φίλτρο (GET) -----
$search     = trim($_GET['q'] ?? '');
$categoryId = (int) ($_GET['category'] ?? 0);
$list       = $books->all($search, $categoryId);
$categories = $books->categories();

$pageTitle    = 'Διαχείριση βιβλίων';
$activePage   = 'dashboard';
$isDashboard  = true;        // κάτω μπάρα στο κινητό
$dashPage     = 'books';
$extraScripts = ['js/confirm.js'];
include '../includes/header.php';
?>

<section class="section dash-home">
    <div class="container">
        <p class="eyebrow"><?= roleName() ?></p>
        <div class="d-flex justify-content-between align-items-center gap-3 mb-3">
            <h1 class="mb-0">Βιβλία</h1>
            <!-- Desktop: κανονικό κουμπί. Στο κινητό υπάρχει το στρογγυλό «+» κάτω δεξιά -->
            <a href="book-form.php" class="btn btn-accent d-none d-lg-inline-flex align-items-center">
                <i class="bi bi-plus-lg me-2"></i>Νέο βιβλίο
            </a>
        </div>

        <?php include '../includes/flash.php'; ?>

        <!-- Αναζήτηση και φίλτρο κατηγορίας -->
        <form method="get" action="books.php" class="search-bar mb-3">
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
        </form>

        <p class="text-muted small mb-2">
            <?= count($list) ?> <?= count($list) === 1 ? 'αντίτυπο' : 'αντίτυπα' ?>
            <?php if ($search !== '' || $categoryId > 0): ?>
                · <a href="books.php">Καθαρισμός φίλτρων</a>
            <?php endif; ?>
        </p>

        <?php if (empty($list)): ?>
            <div class="empty-state">
                <i class="bi bi-journal-x"></i>
                <p class="mb-0">
                    <?= ($search !== '' || $categoryId > 0)
                        ? 'Δεν βρέθηκαν βιβλία με αυτά τα κριτήρια.'
                        : 'Ο κατάλογος είναι άδειος. Πρόσθεσε το πρώτο βιβλίο με το κουμπί «+».' ?>
                </p>
            </div>
        <?php else: ?>
            <div class="book-list">
                <?php foreach ($list as $book): ?>
                    <div class="book-row">
                        <?php include '../includes/book-cover.php'; ?>
                        <div class="book-info">
                            <strong><?= htmlspecialchars($book['title']) ?></strong>
                            <span><?= htmlspecialchars($book['author']) ?> · <?= htmlspecialchars($book['publisher']) ?></span>
                            <span class="book-meta">
                                <?= htmlspecialchars($book['category_name']) ?> · ISBN <?= htmlspecialchars($book['isbn']) ?> · #<?= $book['book_id'] ?>
                            </span>
                            <span class="avail-badge <?= $book['is_available'] ? 'avail-yes' : 'avail-no' ?>">
                                <?= $book['is_available'] ? 'Διαθέσιμο' : 'Κρατημένο / δανεισμένο' ?>
                            </span>
                        </div>
                        <div class="book-actions">
                            <a href="book-form.php?id=<?= $book['book_id'] ?>" class="btn btn-icon" aria-label="Επεξεργασία">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="post" action="books.php"
                                  data-confirm="Να διαγραφεί το «<?= htmlspecialchars($book['title']) ?>»;">
                                <?= csrfField() ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="book_id" value="<?= $book['book_id'] ?>">
                                <button type="submit" class="btn btn-icon btn-icon-danger" aria-label="Διαγραφή">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Κινητό: στρογγυλό κουμπί προσθήκης (Floating Action Button) -->
<a href="book-form.php" class="fab d-lg-none" aria-label="Νέο βιβλίο"><i class="bi bi-plus-lg"></i></a>

<?php include '../includes/footer.php'; ?>
