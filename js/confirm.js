/**
 * Επιβεβαίωση πριν από ενέργειες που δεν αναιρούνται εύκολα
 * (διαγραφή βιβλίου, ακύρωση κράτησης κ.λπ.).
 *
 * Κάθε φόρμα με data-confirm="..." ρωτάει τον χρήστη με αυτό το μήνυμα
 * πριν σταλεί. Ένα αρχείο για όλες τις σελίδες (επαναχρησιμοποίηση).
 */
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            // Αν ο χρήστης πατήσει «Άκυρο», η φόρμα δεν στέλνεται
            if (!confirm(form.dataset.confirm)) {
                e.preventDefault();
            }
        });
    });
});
