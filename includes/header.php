<?php
// Κοινή κεφαλίδα για όλες τις σελίδες.
// Πριν το include ορίζεις:
//   $pageTitle  -> τίτλος σελίδας
//   $base       -> '' για σελίδες στη ρίζα, '../' για member/ και librarian/
//   $activePage -> 'home', 'catalog', 'about', 'contact', 'login', 'register', 'dashboard'
require_once __DIR__ . '/auth.php';   // session + έλεγχος σύνδεσης

$pageTitle  = $pageTitle  ?? 'Κῶδιξ';
$base       = $base       ?? '';
$activePage = $activePage ?? '';

// Είμαστε σε σελίδα του dashboard με συνδεδεμένο χρήστη; (κάτω μπάρα, χωρίς hamburger στο κινητό)
$inDashboard = !empty($isDashboard) && isLoggedIn();

/**
 * Επιστρέφει την κλάση "active" για το link της σελίδας που βλέπουμε.
 *
 * @param string $page       Το όνομα του link
 * @param string $activePage Η σελίδα που είναι ανοιχτή
 * @return string
 */
function navActive($page, $activePage) {
    return $page === $activePage ? ' active" aria-current="page' : '';
}
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title><?= htmlspecialchars($pageTitle) ?> | Βιβλιοθήκη Κῶδιξ</title>

    <!-- Bootstrap 5 + Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Γραμματοσειρές με ελληνικά και πολυτονικά -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Noto+Sans:wght@400;500;600&family=Noto+Serif:ital,wght@0,400;0,600;0,700;1,400&display=swap">

    <!-- Leaflet (χάρτης) -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <!-- Δικό μας στυλ (τελευταίο, για να υπερισχύει) -->
    <link rel="stylesheet" href="<?= $base ?>css/style.css">
</head>
<body class="<?= $inDashboard ? 'has-bottom-nav' : '' ?>">

<nav class="navbar navbar-expand-lg site-nav sticky-top">
    <div class="container">
        <!-- Μέσα στο dashboard το logo κρατάει τον χρήστη στο dashboard, αλλιώς πάει στη δημόσια αρχική -->
        <a class="navbar-brand" href="<?= $base . ($inDashboard ? 'dashboard.php' : 'index.php') ?>">
            <i class="bi bi-book-half me-2"></i>Κῶδιξ
        </a>
        <?php if (isLoggedIn()): ?>
            <!-- Κινητό, συνδεδεμένος χρήστης: το όνομα φαίνεται πάντα (link στο dashboard) -->
            <div class="dash-top-actions d-lg-none">
                <a class="dash-user" href="<?= $base ?>dashboard.php"><i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($_SESSION['username']) ?></a>
                <?php if ($inDashboard): ?>
                    <!-- Στο dashboard δεν υπάρχει hamburger, οπότε η αποσύνδεση είναι εδώ -->
                    <a class="btn btn-accent btn-sm" href="<?= $base ?>logout.php" aria-label="Αποσύνδεση">
                        <i class="bi bi-box-arrow-right"></i>
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        <button class="navbar-toggler<?= $inDashboard ? ' d-none' : '' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Μενού">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <?php if (isLoggedIn()): ?>
                    <!-- Συνδεδεμένος: το μενού του ρόλου (ίδιο με την κάτω μπάρα του κινητού) -->
                    <li class="nav-item"><a class="nav-link<?= ($dashPage ?? '') === 'home' ? ' active" aria-current="page' : '' ?>" href="<?= $base ?>dashboard.php">Αρχική</a></li>
                    <?php foreach (dashboardMenu() as $menuItem): ?>
                        <li class="nav-item"><a class="nav-link<?= ($dashPage ?? '') === $menuItem['key'] ? ' active" aria-current="page' : '' ?>" href="<?= $base . $menuItem['url'] ?>"><?= $menuItem['short'] ?></a></li>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Επισκέπτης: τα links της δημόσιας σελίδας -->
                <li class="nav-item"><a class="nav-link<?= navActive('home', $activePage) ?>" href="<?= $base ?>index.php">Αρχική</a></li>
                <li class="nav-item"><a class="nav-link<?= navActive('catalog', $activePage) ?>" href="<?= $base ?>index.php#catalog">Κατάλογος</a></li>
                <li class="nav-item"><a class="nav-link<?= navActive('about', $activePage) ?>" href="<?= $base ?>index.php#about">Η βιβλιοθήκη</a></li>
                <li class="nav-item"><a class="nav-link<?= navActive('contact', $activePage) ?>" href="<?= $base ?>index.php#visit">Επικοινωνία</a></li>
                <?php endif; ?>
                <?php if (isLoggedIn()): ?>
                    <!-- Συνδεδεμένος χρήστης -->
                    <li class="nav-item ms-lg-3"><a class="nav-link" href="<?= $base ?>dashboard.php"><i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($_SESSION['username']) ?></a></li>
                    <li class="nav-item"><a class="btn btn-accent ms-lg-2 mt-2 mt-lg-0" href="<?= $base ?>logout.php">Αποσύνδεση</a></li>
                <?php else: ?>
                    <!-- Επισκέπτης -->
                    <li class="nav-item ms-lg-3"><a class="nav-link<?= navActive('login', $activePage) ?>" href="<?= $base ?>login.php">Σύνδεση</a></li>
                    <li class="nav-item"><a class="btn btn-accent ms-lg-2 mt-2 mt-lg-0" href="<?= $base ?>register.php">Γίνε μέλος</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<main>
