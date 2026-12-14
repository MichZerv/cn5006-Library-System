/**
 * Διαχείριση βιβλίων: επιβεβαίωση πριν από τη διαγραφή.
 */
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.delete-form').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            const title = form.dataset.title;
            // Αν ο χρήστης πατήσει «Άκυρο», η φόρμα δεν στέλνεται
            if (!confirm('Να διαγραφεί το «' + title + '»;')) {
                e.preventDefault();
            }
        });
    });
});
