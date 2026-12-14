<?php
require_once 'includes/auth.php';

// Ο συνδεδεμένος χρήστης δεν βλέπει τη δημόσια σελίδα: πάει κατευθείαν στο dashboard
// (όπως οι σελίδες σύνδεσης και εγγραφής). Τη δημόσια σελίδα τη βλέπει μετά την αποσύνδεση.
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$pageTitle    = 'Αρχική';
$base         = '';
$activePage   = 'home';
$extraScripts = ['js/map.js'];
include 'includes/header.php';
?>

<!-- ===== HERO ===== -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <p class="eyebrow">Δημοτική Βιβλιοθήκη · Αργυρούπολη</p>
            <h1>Κάθε βιβλίο,<br>μια καινούργια σελίδα.</h1>
            <p class="lead">Δανείσου, κράτησε και παρακολούθησε τα βιβλία σου online.
                Η εγγραφή είναι δωρεάν για όλους τους κατοίκους.</p>
            <div class="d-flex flex-wrap gap-3">
                <?php if (isLoggedIn()): ?>
    <!-- Συνδεδεμένος χρήστης: πάει στο dashboard -->
    <a href="dashboard.php" class="btn btn-accent btn-lg">Πήγαινε στο Dashboard</a>
<?php else: ?>
    <!-- Επισκέπτης: εγγραφή -->
    <a href="register.php" class="btn btn-accent btn-lg">Γίνε μέλος</a>
<?php endif; ?>
                <a href="#catalog" class="btn btn-outline-light btn-lg">Δες τον κατάλογο</a>
            </div>
        </div>
    </div>
</section>

<!-- ===== ΓΙΑΤΙ ΝΑ ΓΙΝΕΙΣ ΜΕΛΟΣ ===== -->
<section class="section" id="catalog">
    <div class="container">
        <div class="section-head">
            <p class="eyebrow">Τι προσφέρουμε</p>
            <h2>Η βιβλιοθήκη, στην οθόνη σου</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature">
                    <i class="bi bi-search"></i>
                    <h3>Αναζήτηση</h3>
                    <p>Ψάξε στον κατάλογο με τίτλο, συγγραφέα ή κατηγορία και δες αμέσως αν το βιβλίο είναι διαθέσιμο.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature">
                    <i class="bi bi-bookmark-check"></i>
                    <h3>Δανεισμός</h3>
                    <p>Κάνε αίτηση δανεισμού από το σπίτι και πέρνα να το παραλάβεις από τη βιβλιοθήκη.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature">
                    <i class="bi bi-clock-history"></i>
                    <h3>Ιστορικό</h3>
                    <p>Δες τι έχεις δανειστεί, πότε πρέπει να το επιστρέψεις και τι διάβασες στο παρελθόν.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== Η ΒΙΒΛΙΟΘΗΚΗ ===== -->
<section class="section section-alt" id="about">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <img src="pictures/library.jpg" alt="Το εσωτερικό της βιβλιοθήκης Κῶδιξ" class="about-img">
            </div>
            <div class="col-lg-6">
                <p class="eyebrow">Η βιβλιοθήκη</p>
                <h2>Γιατί «Κῶδιξ»;</h2>
                <p>Ο κώδιξ (codex) υπήρξε η μεγάλη επανάσταση της γραφής: η στιγμή που η ανθρώπινη σκέψη άφησε πίσω τον εύθραυστο κύλινδρο και απέκτησε σώμα, 
                    ράχη και σελίδες. Είναι η πρώτη μορφή του βιβλίου που διέσωσε τη 
                    μνήμη των αιώνων και σήμερα, ανοιχτή σε όλους, συνεχίζει να μοιράζει 
                    απλόχερα γνώση και να ανοίγει κόσμους στα χέρια μας.</p>
                <p>Θέλαμε μια βιβλιοθήκη που σέβεται αυτή την ιστορία, αλλά λειτουργεί όπως ζούμε σήμερα:
                    με αναγνωστήριο, παιδική γωνιά και έναν κατάλογο που ανοίγει από το κινητό.</p>
                <div class="row text-center stats mt-4">
                    <div class="col-4"><span class="stat-num">12.000+</span><span class="stat-label">βιβλία</span></div>
                    <div class="col-4"><span class="stat-num">60</span><span class="stat-label">θέσεις ανάγνωσης</span></div>
                    <div class="col-4"><span class="stat-num">6</span><span class="stat-label">μέρες τη βδομάδα</span></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== ΕΠΙΣΚΕΨΗ / ΧΑΡΤΗΣ ===== -->
<section class="section" id="visit">
    <div class="container">
        <div class="section-head">
            <p class="eyebrow">Επισκέψου μας</p>
            <h2>Θα μας βρεις στην Αργυρούπολη</h2>
        </div>
        <div class="row g-4">
            <div class="col-lg-8">
                <div id="map" class="map" role="region" aria-label="Χάρτης με τη θέση της βιβλιοθήκης"></div>
            </div>
            <div class="col-lg-4">
                <div class="visit-card">
                    <h3><i class="bi bi-geo-alt"></i> Διεύθυνση</h3>
                    <p>Λεωφ. Κύπρου 40<br>Αργυρούπολη 164 52</p>
                    <h3><i class="bi bi-train-front"></i> Πώς θα έρθεις</h3>
                    <p>Μετρό: σταθμός Αργυρούπολη (Γραμμή 2), περίπου 10 λεπτά με τα πόδια.</p>
                    <h3><i class="bi bi-clock"></i> Ωράριο</h3>
                    <p class="mb-0">Δευ – Παρ: 09:00 – 20:00<br>Σάβ: 10:00 – 15:00</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
