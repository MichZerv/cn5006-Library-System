<?php
/**
 * Εμφανίζει το μήνυμα της προηγούμενης ενέργειας (αν υπάρχει), μία φορά.
 */
$flash = getFlash();
if ($flash): ?>
    <div class="alert alert-<?= $flash['type'] ?> alert-dismissible fade show flash-message" role="alert">
        <?= htmlspecialchars($flash['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Κλείσιμο"></button>
    </div>
<?php endif; ?>
