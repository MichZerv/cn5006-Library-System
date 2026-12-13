// Χάρτης Leaflet για την αρχική σελίδα.
// Για να αλλάξεις τη θέση: δεξί κλικ στο σημείο στο Google Maps,
// κάνε κλικ στις συντεταγμένες (αντιγράφονται) και βάλ' τες εδώ.
const LIBRARY_POS = [37.9050, 23.7490]; // Αργυρούπολη, κατά προσέγγιση

document.addEventListener('DOMContentLoaded', function () {
    const mapEl = document.getElementById('map');
    if (!mapEl || typeof L === 'undefined') return;

    const map = L.map('map', { scrollWheelZoom: false }).setView(LIBRARY_POS, 16);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(map);

    L.marker(LIBRARY_POS)
        .addTo(map)
        .bindPopup('<strong>Βιβλιοθήκη Κῶδιξ</strong><br>Λεωφ. Κύπρου 40, Αργυρούπολη')
        .openPopup();

    // Ενεργοποίηση zoom με ροδέλα μόνο αφού κάνει κλικ ο χρήστης στον χάρτη
    map.on('click', function () { map.scrollWheelZoom.enable(); });
});
