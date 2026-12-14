// Εργασία CN5006 Μαρία Ιουλία Γουναρίδη/ΑΜ:3238617
/**
 * Αρχικοποίηση διαδραστικού χάρτη Leaflet.js.
 * Λαμβάνει τις συντεταγμένες και το κείμενο του popup από τα data-* attributes
 * που αποδίδει η PHP (includes/config.php -> index.php).
 */
document.addEventListener('DOMContentLoaded', () => {
    const mapEl = document.getElementById('library-map') || document.getElementById('map');
    if (!mapEl || typeof L === 'undefined') {
        return;
    }

    const lat = parseFloat(mapEl.dataset.lat);
    const lng = parseFloat(mapEl.dataset.lng);
    const zoom = parseInt(mapEl.dataset.zoom, 10) || 16;
    const popupHtml = mapEl.dataset.popup || '<strong>Δημοτική Βιβλιοθήκη</strong>';

    if (Number.isNaN(lat) || Number.isNaN(lng)) {
        return;
    }

    const pos = [lat, lng];
    const map = L.map(mapEl).setView(pos, zoom);

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);

    L.marker(pos)
        .addTo(map)
        .bindPopup(popupHtml)
        .openPopup();
});