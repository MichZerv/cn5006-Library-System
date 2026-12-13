<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

// Αν είναι ήδη συνδεδεμένος, δεν χρειάζεται εγγραφή
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$errors = [];
$first_name = $last_name = $username = $email = $phone = $role_id = '';

// Ο κώδικας τρέχει μόνο όταν πατηθεί το κουμπί «Εγγραφή»
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. Παίρνουμε τα δεδομένα της φόρμας (trim = σβήνει κενά στην αρχή/τέλος)
    $first_name       = trim($_POST['first_name'] ?? '');
    $last_name        = trim($_POST['last_name'] ?? '');
    $username         = trim($_POST['username'] ?? '');
    $email            = trim($_POST['email'] ?? '');
    $phone            = trim($_POST['phone'] ?? '');
    $password         = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';
    $role_id          = $_POST['role_id'] ?? '';
    $reg_code         = trim($_POST['reg_code'] ?? '');

    // 2. Έλεγχοι
    if ($first_name === '' || $last_name === '' || $username === '' || $email === '' || $phone === '' || $password === '') {
        $errors[] = 'Συμπλήρωσε όλα τα πεδία.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Το email δεν είναι έγκυρο.';
    }
    if (!preg_match('/^[0-9]{10}$/', $phone)) {
        $errors[] = 'Το τηλέφωνο πρέπει να έχει 10 ψηφία.';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Ο κωδικός πρέπει να έχει τουλάχιστον 8 χαρακτήρες.';
    }
    if ($password !== $password_confirm) {
        $errors[] = 'Οι κωδικοί δεν ταιριάζουν.';
    }

    // Ο κωδικός εγγραφής πρέπει να ταιριάζει με τον ρόλο που επιλέχθηκε
    if ($role_id === '1') {
        if ($reg_code !== 'MEMB2026') {
            $errors[] = 'Ο κωδικός εγγραφής δεν είναι σωστός για μέλη.';
        }
    } elseif ($role_id === '2') {
        if ($reg_code !== 'LIBR2026') {
            $errors[] = 'Ο κωδικός εγγραφής δεν είναι σωστός για βιβλιοθηκονόμους.';
        }
    } else {
        $errors[] = 'Επίλεξε ρόλο.';
    }

    // 3. Υπάρχει ήδη χρήστης με αυτό το username ή email;
    if (empty($errors)) {
        $stmt = mysqli_prepare($conn, 'SELECT user_id FROM users WHERE username = ? OR email = ?');
        mysqli_stmt_bind_param($stmt, 'ss', $username, $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            $errors[] = 'Το όνομα χρήστη ή το email χρησιμοποιείται ήδη.';
        }
        mysqli_stmt_close($stmt);
    }

    // 4. Όλα εντάξει: αποθήκευση στη βάση
    if (empty($errors)) {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = mysqli_prepare($conn,
            'INSERT INTO users (username, email, password_hash, first_name, last_name, phone, role_id)
             VALUES (?, ?, ?, ?, ?, ?, ?)');
        mysqli_stmt_bind_param($stmt, 'ssssssi', $username, $email, $password_hash, $first_name, $last_name, $phone, $role_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        // Μεταφορά στη σύνδεση με μήνυμα επιτυχίας
        header('Location: login.php?registered=1');
        exit;
    }
}

$pageTitle  = 'Εγγραφή';
$base       = '';
$activePage = 'register';
$extraScripts = ['js/validation.js'];
include 'includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">

                <h1 class="mb-2">Εγγραφή μέλους</h1>
                <p class="mb-4">Συμπλήρωσε τα στοιχεία σου για να γίνεις μέλος της βιβλιοθήκης.</p>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?= $error ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post" action="register.php" id="registerForm" novalidate>

                    <div class="row">
                        <div class="col-sm-6 mb-3">
                            <label for="first_name" class="form-label">Όνομα</label>
                            <input type="text" class="form-control" id="first_name" name="first_name"
                                   value="<?= htmlspecialchars($first_name) ?>" required>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <label for="last_name" class="form-label">Επώνυμο</label>
                            <input type="text" class="form-control" id="last_name" name="last_name"
                                   value="<?= htmlspecialchars($last_name) ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="username" class="form-label">Όνομα χρήστη</label>
                        <input type="text" class="form-control" id="username" name="username"
                               value="<?= htmlspecialchars($username) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email"
                               value="<?= htmlspecialchars($email) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">Τηλέφωνο</label>
                        <input type="tel" class="form-control" id="phone" name="phone"
                               value="<?= htmlspecialchars($phone) ?>" placeholder="π.χ. 6912345678" required>
                    </div>

                    <div class="row">
                        <div class="col-sm-6 mb-3">
                            <label for="role_id" class="form-label">Ρόλος</label>
                            <select class="form-select" id="role_id" name="role_id" required>
                                <option value="">-- Επίλεξε ρόλο --</option>
                                <option value="1" <?= $role_id === '1' ? 'selected' : '' ?>>Μέλος</option>
                                <option value="2" <?= $role_id === '2' ? 'selected' : '' ?>>Βιβλιοθηκονόμος</option>
                            </select>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <label for="reg_code" class="form-label">Κωδικός εγγραφής</label>
                            <input type="text" class="form-control" id="reg_code" name="reg_code" required>
                            <div class="form-text">Τον δίνει η Διεύθυνση της βιβλιοθήκης.</div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-6 mb-3">
                            <label for="password" class="form-label">Κωδικός</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <label for="password_confirm" class="form-label">Επιβεβαίωση κωδικού</label>
                            <input type="password" class="form-control" id="password_confirm" name="password_confirm" required>
                        </div>
                    </div>
                    <p class="small text-muted">Ο κωδικός πρέπει να έχει τουλάχιστον 8 χαρακτήρες.</p>

                    <button type="submit" class="btn btn-accent w-100 mt-2">Εγγραφή</button>

                </form>

                <p class="text-center mt-4">
                    Έχεις ήδη λογαριασμό; <a href="login.php">Σύνδεση</a>
                </p>

            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
