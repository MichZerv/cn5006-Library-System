<?php
/**
 * Κάτω μπάρα πλοήγησης (bottom navigation) του dashboard.
 *
 * Εμφανίζεται μόνο σε συνδεδεμένους χρήστες, μόνο στις σελίδες του dashboard
 * και μόνο σε κινητό/tablet (στο desktop την κρύβει το CSS).
 * Τη φορτώνει το footer.php όταν η σελίδα έχει $isDashboard = true.
 *
 * Χρησιμοποιεί:
 *   $base     -> διαδρομή προς τη ρίζα του site ('' ή '../')
 *   $dashPage -> ποιο εικονίδιο είναι ενεργό ('home', 'catalog', 'books', ...)
 */
$dashPage = $dashPage ?? 'home';

// Πρώτο κουμπί: η αρχική του dashboard, μετά το μενού του ρόλου
$navItems = array_merge(
    [['key' => 'home', 'short' => 'Αρχική', 'icon' => 'bi-house', 'url' => 'dashboard.php']],
    dashboardMenu()
);
?>
<nav class="bottom-nav" aria-label="Μενού dashboard">
    <?php foreach ($navItems as $item): ?>
        <?php $isActive = $item['key'] === $dashPage; ?>
        <a href="<?= $base . $item['url'] ?>"
           class="bottom-nav-item<?= $isActive ? ' active' : '' ?>"
           <?= $isActive ? 'aria-current="page"' : '' ?>>
            <i class="bi <?= $item['icon'] ?>"></i>
            <span><?= $item['short'] ?></span>
        </a>
    <?php endforeach; ?>
</nav>
