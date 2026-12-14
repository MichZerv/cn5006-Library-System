<?php
/**
 * Μία γραμμή δανεισμού με μπάρα προόδου (επαναχρησιμοποιείται σε πολλές σελίδες).
 *
 * Χρησιμοποιεί:
 *   $loan       -> ο δανεισμός (από Loan::activeForUser ή Loan::activeAll)
 *   $showMember -> true για να φαίνεται και το μέλος (σελίδες βιβλιοθηκονόμου)
 *   $showReturn -> true για κουμπί «Καταχώριση επιστροφής» (μόνο librarian/loans.php)
 */
$due = Loan::dueInfo($loan['days_left']);
?>
<div class="loan-item loan-<?= $due['status'] ?>">
    <div class="d-flex justify-content-between align-items-start gap-2">
        <div class="loan-book">
            <strong><?= htmlspecialchars($loan['title']) ?></strong>
            <span><?= htmlspecialchars($loan['author']) ?></span>
            <?php if (!empty($showMember)): ?>
                <span><i class="bi bi-person me-1"></i><?= htmlspecialchars($loan['first_name'] . ' ' . $loan['last_name']) ?></span>
            <?php endif; ?>
        </div>
        <span class="loan-badge"><?= $due['text'] ?></span>
    </div>
    <div class="progress loan-progress" role="progressbar" aria-label="Πρόοδος δανεισμού"
         aria-valuenow="<?= $due['percent'] ?>" aria-valuemin="0" aria-valuemax="100">
        <div class="progress-bar" style="width: <?= $due['percent'] ?>%"></div>
    </div>
    <small class="loan-dates">
        Δανεισμός <?= date('d/m', strtotime($loan['loan_date'])) ?> · Επιστροφή έως <?= date('d/m/Y', strtotime($loan['due_date'])) ?>
    </small>
    <?php if (!empty($showReturn)): ?>
        <form method="post" action="loans.php" class="mt-2"
              data-confirm="Επιστράφηκε το «<?= htmlspecialchars($loan['title']) ?>»;">
            <?= csrfField() ?>
            <input type="hidden" name="loan_id" value="<?= $loan['loan_id'] ?>">
            <button type="submit" class="btn btn-accent btn-action w-100">
                <i class="bi bi-box-arrow-in-down me-1"></i>Καταχώριση επιστροφής
            </button>
        </form>
    <?php endif; ?>
</div>
