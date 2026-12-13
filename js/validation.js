/**
 * Έλεγχος εγκυρότητας φορμών στον browser (client-side validation).
 * Οι ίδιοι έλεγχοι γίνονται ξανά στην PHP (server-side), γιατί ο έλεγχος
 * του browser μπορεί να παρακαμφθεί.
 */

/**
 * Εμφανίζει μήνυμα λάθους κάτω από ένα πεδίο (με τα στυλ του Bootstrap).
 *
 * @param {HTMLElement} input   Το πεδίο της φόρμας
 * @param {string}      message Το μήνυμα λάθους
 */
function showError(input, message) {
    input.classList.add('is-invalid');

    // Αν δεν υπάρχει ήδη κουτάκι για το μήνυμα, το δημιουργούμε
    let feedback = input.parentElement.querySelector('.invalid-feedback');
    if (!feedback) {
        feedback = document.createElement('div');
        feedback.className = 'invalid-feedback';
        input.parentElement.appendChild(feedback);
    }
    feedback.textContent = message;
}

/**
 * Καθαρίζει το λάθος από ένα πεδίο.
 *
 * @param {HTMLElement} input Το πεδίο της φόρμας
 */
function clearError(input) {
    input.classList.remove('is-invalid');
}

/**
 * Ελέγχει αν μια τιμή είναι κενή (ή έχει μόνο κενά).
 *
 * @param {string} value Η τιμή που ελέγχουμε
 * @returns {boolean} true αν είναι κενή
 */
function isEmpty(value) {
    return value.trim() === '';
}

/**
 * Ελέγχει όλα τα πεδία της φόρμας εγγραφής.
 *
 * @param {HTMLFormElement} form Η φόρμα εγγραφής
 * @returns {boolean} true αν όλα τα πεδία είναι σωστά
 */
function validateRegisterForm(form) {
    const f = form.elements;
    let valid = true;

    // Καθαρίζουμε τα παλιά λάθη πριν τον νέο έλεγχο
    form.querySelectorAll('.form-control, .form-select').forEach(clearError);

    if (isEmpty(f.first_name.value)) {
        showError(f.first_name, 'Συμπλήρωσε το όνομα.');
        valid = false;
    }
    if (isEmpty(f.last_name.value)) {
        showError(f.last_name, 'Συμπλήρωσε το επώνυμο.');
        valid = false;
    }
    if (isEmpty(f.username.value)) {
        showError(f.username, 'Συμπλήρωσε όνομα χρήστη.');
        valid = false;
    }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(f.email.value.trim())) {
        showError(f.email, 'Γράψε ένα έγκυρο email (π.χ. name@example.com).');
        valid = false;
    }
    if (!/^[0-9]{10}$/.test(f.phone.value.trim())) {
        showError(f.phone, 'Το τηλέφωνο πρέπει να έχει 10 ψηφία.');
        valid = false;
    }
    if (f.role_id.value === '') {
        showError(f.role_id, 'Επίλεξε ρόλο.');
        valid = false;
    }
    // Εδώ ελέγχουμε μόνο ότι γράφτηκε κάτι. Το αν ο κωδικός είναι σωστός
    // το ελέγχει ΜΟΝΟ η PHP, για να μη φαίνονται οι κωδικοί στον browser.
    if (isEmpty(f.reg_code.value)) {
        showError(f.reg_code, 'Γράψε τον κωδικό εγγραφής.');
        valid = false;
    }
    if (f.password.value.length < 8) {
        showError(f.password, 'Ο κωδικός πρέπει να έχει τουλάχιστον 8 χαρακτήρες.');
        valid = false;
    }
    if (f.password_confirm.value !== f.password.value || isEmpty(f.password_confirm.value)) {
        showError(f.password_confirm, 'Οι κωδικοί δεν ταιριάζουν.');
        valid = false;
    }

    return valid;
}

// Σύνδεση των ελέγχων με τις φόρμες όταν φορτώσει η σελίδα
document.addEventListener('DOMContentLoaded', function () {
    const registerForm = document.getElementById('registerForm');

    if (registerForm) {
        // Στο πάτημα του κουμπιού: αν υπάρχει λάθος, η φόρμα δεν στέλνεται
        registerForm.addEventListener('submit', function (e) {
            if (!validateRegisterForm(registerForm)) {
                e.preventDefault();
            }
        });

        // Μόλις ο χρήστης αρχίσει να διορθώνει ένα πεδίο, φεύγει το κόκκινο
        registerForm.querySelectorAll('.form-control, .form-select').forEach(function (input) {
            input.addEventListener('input', function () {
                clearError(input);
            });
        });
    }
});