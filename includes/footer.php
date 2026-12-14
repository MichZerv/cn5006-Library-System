<?php $base = $base ?? ''; ?>
</main>

<footer class="site-footer">
    <div class="container">
        <div class="row gy-4">
            <div class="col-md-4">
                <p class="footer-brand"><i class="bi bi-book-half me-2"></i>Κῶδιξ</p>
                <p class="small mb-0">Δημοτική δανειστική βιβλιοθήκη στην Αργυρούπολη.<br>Βιβλία για όλους, από το 2026.</p>
            </div>
            <div class="col-md-4">
                <p class="footer-title">Επικοινωνία</p>
                <ul class="list-unstyled small mb-0">
                    <li><i class="bi bi-geo-alt me-2"></i>Λεωφ. Κύπρου 40, Αργυρούπολη 164 52</li>
                    <li><i class="bi bi-telephone me-2"></i>210 960 0000</li>
                    <li><i class="bi bi-envelope me-2"></i>info@kodix.gr</li>
                </ul>
            </div>
            <div class="col-md-4">
                <p class="footer-title">Ωράριο</p>
                <ul class="list-unstyled small mb-0">
                    <li>Δευτέρα – Παρασκευή: 09:00 – 20:00</li>
                    <li>Σάββατο: 10:00 – 15:00</li>
                    <li>Κυριακή: κλειστά</li>
                </ul>
            </div>
        </div>
        <hr>
        <div class="d-flex flex-column flex-md-row justify-content-between small gap-2">
            <span>&copy; <?= date('Y') ?> Βιβλιοθήκη Κῶδιξ</span>
            <span>Φωτογραφίες: Clem Onojeghuo / Unsplash, Δημοτική Βιβλιοθήκη Πατρών / kede.gr · Χάρτης: &copy; OpenStreetMap</span>
        </div>
    </div>
</footer>

<?php
// Κάτω μπάρα πλοήγησης: μόνο στις σελίδες του dashboard, για συνδεδεμένους
if (!empty($isDashboard) && isLoggedIn()) {
    include __DIR__ . '/bottom-nav.php';
}
?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= $base ?>js/main.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<?php if (!empty($extraScripts)) foreach ($extraScripts as $s): ?>
<script src="<?= $base . $s ?>"></script>
<?php endforeach; ?>
</body>
</html>
