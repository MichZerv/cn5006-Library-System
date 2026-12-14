/**
 * Αρχική του dashboard: οι αριθμοί των καρτών «μετράνε» από το 0
 * μέχρι την τιμή τους όταν ανοίγει η σελίδα.
 */

/**
 * Κινεί έναν αριθμό από το 0 μέχρι την τελική τιμή του.
 *
 * @param {HTMLElement} element  Το στοιχείο με data-count
 * @param {number}      duration Διάρκεια σε milliseconds
 */
function countUp(element, duration) {
    const target = parseInt(element.dataset.count, 10);
    if (target === 0) return;                 // το 0 δεν χρειάζεται κίνηση

    const start = performance.now();

    function step(now) {
        // Πόσο έχει προχωρήσει η κίνηση (0 έως 1), με «φρενάρισμα» στο τέλος
        const progress = Math.min((now - start) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        element.textContent = Math.round(target * eased);

        if (progress < 1) {
            requestAnimationFrame(step);
        }
    }

    element.textContent = '0';
    requestAnimationFrame(step);
}

document.addEventListener('DOMContentLoaded', function () {
    // Σεβόμαστε όσους έχουν ζητήσει λιγότερη κίνηση στη συσκευή τους
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    document.querySelectorAll('[data-count]').forEach(function (element) {
        countUp(element, 700);
    });
});
