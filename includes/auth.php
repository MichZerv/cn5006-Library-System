<?php
/**
 * Έλεγχος σύνδεσης και ρόλων χρηστών (RBAC: Role-Based Access Control).
 *
 * Το αρχείο ξεκινάει το session και περιέχει τις συναρτήσεις που
 * προστατεύουν τις σελίδες. Το κάνει include κάθε σελίδα (μέσω του header.php).
 */

// Ξεκινάμε το session μόνο αν δεν έχει ήδη ξεκινήσει
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Οι ρόλοι, όπως είναι στον πίνακα roles της βάσης
define('ROLE_MEMBER', 1);
define('ROLE_LIBRARIAN', 2);

/**
 * Ελέγχει αν ο χρήστης είναι συνδεδεμένος.
 *
 * @return bool true αν υπάρχει ενεργό session χρήστη
 */
function isLoggedIn()
{
    return isset($_SESSION['user_id']);
}

/**
 * Επιτρέπει την πρόσβαση μόνο σε συνδεδεμένους χρήστες.
 * Αν δεν υπάρχει session, μεταφέρει τον χρήστη στη σελίδα σύνδεσης.
 *
 * @param string $base Διαδρομή προς τη ρίζα του site ('' ή '../')
 * @return void
 */
function requireLogin($base = '')
{
    if (!isLoggedIn()) {
        header('Location: ' . $base . 'login.php');
        exit;
    }
}

/**
 * Επιτρέπει την πρόσβαση μόνο σε χρήστες συγκεκριμένου ρόλου.
 * Αν ο χρήστης έχει άλλο ρόλο, εμφανίζει μήνυμα "Forbidden Action".
 *
 * @param int    $roleId Ο ρόλος που επιτρέπεται (ROLE_MEMBER ή ROLE_LIBRARIAN)
 * @param string $base   Διαδρομή προς τη ρίζα του site ('' ή '../')
 * @return void
 */
function requireRole($roleId, $base = '')
{
    requireLogin($base);

    if ($_SESSION['role_id'] !== $roleId) {
        http_response_code(403);

        $pageTitle  = 'Forbidden Action';
        $activePage = '';
        include __DIR__ . '/header.php';
        ?>
        <section class="section">
            <div class="container text-center">
                <i class="bi bi-shield-lock display-1 text-danger"></i>
                <h1 class="mt-3">Forbidden Action</h1>
                <p>Δεν έχεις δικαίωμα πρόσβασης σε αυτή τη σελίδα με τον ρόλο σου.</p>
                <a href="<?= $base ?>dashboard.php" class="btn btn-accent">Επιστροφή στο Dashboard</a>
            </div>
        </section>
        <?php
        include __DIR__ . '/footer.php';
        exit;
    }
}

/**
 * Επιστρέφει το μενού του dashboard για τον ρόλο του συνδεδεμένου χρήστη.
 * Το ίδιο μενού χρησιμοποιούν οι κάρτες του dashboard και η κάτω μπάρα
 * του κινητού, ώστε να ορίζεται σε ένα μόνο σημείο.
 *
 * @return array Λίστα από στοιχεία με κλειδιά:
 *               key (αναγνωριστικό), title (πλήρης τίτλος), short (σύντομος
 *               τίτλος για την κάτω μπάρα), icon (Bootstrap Icon), url
 */
function dashboardMenu()
{
    if ($_SESSION['role_id'] === ROLE_LIBRARIAN) {
        return [
            ['key' => 'books',        'title' => 'Διαχείριση βιβλίων', 'short' => 'Βιβλία',     'icon' => 'bi-journal-bookmark', 'url' => 'librarian/books.php'],
            ['key' => 'reservations', 'title' => 'Κρατήσεις',          'short' => 'Κρατήσεις',  'icon' => 'bi-calendar-check',   'url' => 'librarian/reservations.php'],
            ['key' => 'loans',        'title' => 'Δανεισμοί',          'short' => 'Δανεισμοί',  'icon' => 'bi-arrow-left-right', 'url' => 'librarian/loans.php'],
        ];
    }

    return [
        ['key' => 'catalog',      'title' => 'Κατάλογος βιβλίων', 'short' => 'Κατάλογος',  'icon' => 'bi-search',         'url' => 'member/catalog.php'],
        ['key' => 'reservations', 'title' => 'Οι κρατήσεις μου',  'short' => 'Κρατήσεις',  'icon' => 'bi-bookmark-check', 'url' => 'member/reservations.php'],
        ['key' => 'loans',        'title' => 'Οι δανεισμοί μου',  'short' => 'Δανεισμοί',  'icon' => 'bi-clock-history',  'url' => 'member/loans.php'],
    ];
}

/**
 * Επιστρέφει το όνομα του ρόλου του συνδεδεμένου χρήστη.
 *
 * @return string «Μέλος» ή «Βιβλιοθηκονόμος»
 */
function roleName()
{
    return $_SESSION['role_id'] === ROLE_LIBRARIAN ? 'Βιβλιοθηκονόμος' : 'Μέλος';
}

/* ===== Μέρος Β': ασφάλεια φορμών (CSRF) και μηνύματα ===== */

/**
 * Επιστρέφει το «κλειδί» CSRF του session (το φτιάχνει την πρώτη φορά).
 * Κάθε φόρμα που αλλάζει δεδομένα το στέλνει κρυφά, και ο server ελέγχει
 * ότι ταιριάζει. Έτσι μια ξένη σελίδα δεν μπορεί να στείλει φόρμα
 * «για λογαριασμό» του χρήστη (Cross-Site Request Forgery).
 *
 * @return string
 */
function csrfToken()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Τυπώνει το κρυφό πεδίο CSRF μέσα σε μια φόρμα.
 *
 * @return string
 */
function csrfField()
{
    return '<input type="hidden" name="csrf_token" value="' . csrfToken() . '">';
}

/**
 * Ελέγχει το κλειδί CSRF μιας φόρμας POST. Αν δεν ταιριάζει, σταματάει τη σελίδα.
 *
 * @return void
 */
function verifyCsrf()
{
    $sent = $_POST['csrf_token'] ?? '';
    if (!hash_equals(csrfToken(), $sent)) {
        http_response_code(400);
        die('Η φόρμα έληξε ή δεν είναι έγκυρη. Γύρνα πίσω και δοκίμασε ξανά.');
    }
}

/**
 * Κρατάει ένα μήνυμα για να εμφανιστεί στην ΕΠΟΜΕΝΗ σελίδα
 * (μετά από ανακατεύθυνση, π.χ. «Το βιβλίο προστέθηκε»).
 *
 * @param string $type    'success' ή 'danger'
 * @param string $message Το μήνυμα
 * @return void
 */
function setFlash($type, $message)
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/**
 * Επιστρέφει το μήνυμα (αν υπάρχει) και το σβήνει, για να φανεί μία φορά.
 *
 * @return array|null Κλειδιά: type, message
 */
function getFlash()
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}
