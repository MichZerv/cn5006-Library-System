// Μενού κινητού: κλείνει όταν πατάμε link ή οπουδήποτε έξω από αυτό
document.addEventListener('DOMContentLoaded', function () {
    const menu = document.getElementById('mainNav');
    if (!menu) return;

    const collapse = bootstrap.Collapse.getOrCreateInstance(menu, { toggle: false });

    // 1. Πάτημα σε link του μενού
    menu.querySelectorAll('.nav-link').forEach(function (link) {
        link.addEventListener('click', function (e) {
            if (!menu.classList.contains('show')) return;   // υπολογιστής: δεν κάνουμε τίποτα

            const target = link.hash ? document.querySelector(link.hash) : null;

            if (target) {
                // Link σε ενότητα της ίδιας σελίδας: πρώτα κλείνει το μενού, μετά κύλιση
                e.preventDefault();
                menu.addEventListener('hidden.bs.collapse', function () {
                    target.scrollIntoView();
                }, { once: true });
            }
            collapse.hide();
        });
    });

    // 2. Πάτημα οπουδήποτε έξω από το navbar
    document.addEventListener('click', function (e) {
        if (menu.classList.contains('show') && !e.target.closest('.navbar')) {
            collapse.hide();
        }
    });
});