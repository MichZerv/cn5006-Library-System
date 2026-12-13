<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

// Αν είναι ήδη συνδεδεμένος, δεν χρειάζεται να ξαναμπεί
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$email = '';

// Ο κώδικας τρέχει μόνο όταν πατηθεί το κουμπί «Σύνδεση»
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. Παίρνουμε τα δεδομένα της φόρμας
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // 2. Έλεγχοι εγκυρότητας
    if ($email === '' || $password === '') {
        $error = 'Συμπλήρωσε email και κωδικό.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Το email δεν είναι έγκυρο.';
    }

    // 3. Ψάχνουμε τον χρήστη στη βάση με βάση το email
    if ($error === '') {
        $stmt = mysqli_prepare($conn, 'SELECT user_id, username, password_hash, role_id FROM users WHERE email = ?');
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user   = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        // 4. Υπάρχει ο χρήστης ΚΑΙ ο κωδικός ταιριάζει με το hash;
        if ($user && password_verify($password, $user['password_hash'])) {

            // Νέο session id για ασφάλεια (προστασία από session fixation)
            session_regenerate_id(true);

            // 5. Αποθηκεύουμε στο session ό,τι ζητάει η εκφώνηση
            $_SESSION['user_id']  = (int) $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role_id']  = (int) $user['role_id'];

            header('Location: dashboard.php');
            exit;
        }

        // Ίδιο μήνυμα για λάθος email και λάθος κωδικό (δεν λέμε ποιο από τα δύο)
        $error = 'Λάθος email ή κωδικός.';
    }
}

$pageTitle    = 'Σύνδεση';
$base         = '';
$activePage   = 'login';
$extraScripts = ['js/validation.js'];
include 'includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">

                <h1 class="mb-2">Σύνδεση</h1>
                <p class="mb-4">Συνδέσου με το email και τον κωδικό σου.</p>

                <?php if (isset($_GET['registered'])): ?>
                    <div class="alert alert-success">Η εγγραφή ολοκληρώθηκε! Μπορείς τώρα να συνδεθείς.</div>
                <?php endif; ?>

                <?php if ($error !== ''): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>

                <form method="post" action="login.php" id="loginForm" novalidate>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email"
                               value="<?= htmlspecialchars($email) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Κωδικός</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>

                    <button type="submit" class="btn btn-accent w-100 mt-2">Σύνδεση</button>

                </form>

                <p class="text-center mt-4">
                    Δεν έχεις λογαριασμό; <a href="register.php">Εγγραφή</a>
                </p>

            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
