<?php
/**
 * Μικρό εξώφυλλο βιβλίου (επαναχρησιμοποιείται σε κατάλογο και διαχείριση).
 * Αν δεν υπάρχει εικόνα, δείχνει ένα χρωματιστό «βιβλίο» με το πρώτο γράμμα του τίτλου.
 *
 * Χρησιμοποιεί: $book (με title, cover_image), $base
 */
?>
<?php if (!empty($book['cover_image'])): ?>
    <img src="<?= $base ?>pictures/covers/<?= htmlspecialchars($book['cover_image']) ?>"
         alt="Εξώφυλλο: <?= htmlspecialchars($book['title']) ?>" class="book-cover" loading="lazy">
<?php else: ?>
    <div class="book-cover book-cover-empty" aria-hidden="true">
        <?= htmlspecialchars(mb_strtoupper(mb_substr($book['title'], 0, 1))) ?>
    </div>
<?php endif; ?>
