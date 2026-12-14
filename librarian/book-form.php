<?php
// Φόρμα βιβλίου: προσθήκη (χωρίς id) ή επεξεργασία (με ?id=)
$base = '../';
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../includes/Book.php';
requireRole(ROLE_LIBRARIAN, $base);   // μόνο για βιβλιοθηκονόμους

$books  = new Book($conn);
$bookId = (int) ($_GET['id'] ?? 0);
$isEdit = $bookId > 0;
$errors = [];

// Τιμές της φόρμας: κενές για νέο βιβλίο, από τη βάση για επεξεργασία
$data = ['title' => '', 'author' => '', 'publisher' => '', 'isbn' => '',
         'category_id' => 0, 'description' => '', 'cover_image' => null];
$copies = 1;

if ($isEdit) {
    $existing = $books->find($bookId);
    if ($existing === null) {
        setFlash('danger', 'Το βιβλίο δεν βρέθηκε.');
        header('Location: books.php');
        exit;
    }
    $data = array_intersect_key($existing, $data);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    // 1. Τα δεδομένα της φόρμας
    $data['title']       = trim($_POST['title'] ?? '');
    $data['author']      = trim($_POST['author'] ?? '');
    $data['publisher']   = trim($_POST['publisher'] ?? '');
    $data['isbn']        = trim($_POST['isbn'] ?? '');
    $data['category_id'] = (int) ($_POST['category_id'] ?? 0);
    $description         = trim($_POST['description'] ?? '');
    $data['description'] = $description === '' ? null : $description;
    $copies              = (int) ($_POST['copies'] ?? 1);

    // 2. Έλεγχοι (ίδιοι για προσθήκη και επεξεργασία, στην κλάση Book)
    $errors = $books->validate($data);
    if (!$isEdit && ($copies < 1 || $copies > 20)) {
        $errors[] = 'Τα αντίτυπα πρέπει να είναι από 1 έως 20.';
    }

    // 3. Εξώφυλλο (προαιρετικό): ανεβαίνει μόνο αν δεν υπάρχουν άλλα λάθη
    $oldCover = $data['cover_image'];
    if (empty($errors) && ($_FILES['cover']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
        $upload = $books->uploadCover($_FILES['cover']);
        if ($upload['ok']) {
            $data['cover_image'] = $upload['filename'];
        } else {
            $errors[] = $upload['message'];
        }
    }

    // 4. Αποθήκευση
    if (empty($errors)) {
        if ($isEdit) {
            $books->update($bookId, $data);
            if ($oldCover !== $data['cover_image']) {
                $books->deleteCoverIfUnused($oldCover);   // το παλιό εξώφυλλο, αν δεν το χρειάζεται άλλο βιβλίο
            }
            setFlash('success', 'Οι αλλαγές στο «' . $data['title'] . '» αποθηκεύτηκαν.');
        } else {
            // Κάθε γραμμή του πίνακα books είναι ένα αντίτυπο
            for ($i = 0; $i < $copies; $i++) {
                $books->create($data);
            }
            setFlash('success', $copies === 1
                ? 'Το «' . $data['title'] . '» προστέθηκε.'
                : 'Προστέθηκαν ' . $copies . ' αντίτυπα του «' . $data['title'] . '».');
        }
        header('Location: books.php');
        exit;
    }
}

$categories = $books->categories();

$pageTitle    = $isEdit ? 'Επεξεργασία βιβλίου' : 'Νέο βιβλίο';
$activePage   = 'dashboard';
$isDashboard  = true;
$dashPage     = 'books';
$extraScripts = ['js/validation.js'];
include '../includes/header.php';
?>

<section class="section dash-home">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">

                <a href="books.php" class="back-link"><i class="bi bi-arrow-left me-1"></i>Βιβλία</a>
                <h1 class="mb-3"><?= $isEdit ? 'Επεξεργασία βιβλίου' : 'Νέο βιβλίο' ?></h1>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post" enctype="multipart/form-data" id="bookForm" novalidate
                      action="book-form.php<?= $isEdit ? '?id=' . $bookId : '' ?>">
                    <?= csrfField() ?>

                    <div class="mb-3">
                        <label for="title" class="form-label">Τίτλος</label>
                        <input type="text" class="form-control" id="title" name="title" maxlength="200"
                               value="<?= htmlspecialchars($data['title']) ?>" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="author" class="form-label">Συγγραφέας</label>
                            <input type="text" class="form-control" id="author" name="author" maxlength="150"
                                   value="<?= htmlspecialchars($data['author']) ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="publisher" class="form-label">Εκδόσεις</label>
                            <input type="text" class="form-control" id="publisher" name="publisher" maxlength="100"
                                   value="<?= htmlspecialchars($data['publisher']) ?>" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="isbn" class="form-label">ISBN</label>
                            <input type="text" class="form-control" id="isbn" name="isbn" maxlength="20"
                                   inputmode="numeric" placeholder="978-960-03-1234-5"
                                   value="<?= htmlspecialchars($data['isbn']) ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="category_id" class="form-label">Κατηγορία</label>
                            <select class="form-select" id="category_id" name="category_id" required>
                                <option value="">-- Επίλεξε κατηγορία --</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?= $category['category_id'] ?>"
                                        <?= (int) $data['category_id'] === (int) $category['category_id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($category['category_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Περιγραφή <span class="text-muted">(προαιρετικό)</span></label>
                        <textarea class="form-control" id="description" name="description" rows="3"><?= htmlspecialchars($data['description'] ?? '') ?></textarea>
                    </div>

                    <div class="row align-items-end">
                        <div class="col-md-8 mb-3">
                            <label for="cover" class="form-label">Εξώφυλλο <span class="text-muted">(προαιρετικό, JPG/PNG/WEBP έως 2 MB)</span></label>
                            <input type="file" class="form-control" id="cover" name="cover" accept="image/jpeg,image/png,image/webp">
                            <?php if ($isEdit && !empty($data['cover_image'])): ?>
                                <div class="form-text">Υπάρχει ήδη εξώφυλλο. Αν ανεβάσεις νέο, θα το αντικαταστήσει.</div>
                            <?php endif; ?>
                        </div>
                        <?php if (!$isEdit): ?>
                            <div class="col-md-4 mb-3">
                                <label for="copies" class="form-label">Αντίτυπα</label>
                                <input type="number" class="form-control" id="copies" name="copies"
                                       min="1" max="20" value="<?= $copies ?>" inputmode="numeric" required>
                            </div>
                        <?php endif; ?>
                    </div>

                    <button type="submit" class="btn btn-accent btn-lg w-100 mt-2">
                        <?= $isEdit ? 'Αποθήκευση αλλαγών' : 'Προσθήκη βιβλίου' ?>
                    </button>
                </form>

            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
