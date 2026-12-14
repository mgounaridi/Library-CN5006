<?php
// Εργασία CN5006 Μαρία Ιουλία Γουναρίδη/ΑΜ:3238617
/**
 * Κοινό υποσέλιδο (Footer) και φόρτωση JavaScript αρχείων
 *
 * @package Library_CN5006
 */
?>
</main>
<footer class="site-footer bg-light py-4 mt-auto">
    <div class="container text-center">
        <p class="mb-1">&copy; 2026 <?= e(APP_NAME) ?></p>
        <p class="mb-2">Εργασία CN5006 - Μαρία Ιουλία Γουναρίδη - AM: 3238617</p>
        <details class="credits-details d-inline-block">
            <summary>Πηγές Εικόνων &amp; Χάρτη</summary>
            <div class="credits-list mt-2 small">
                <span>Φωτογραφίες βιβλιοθήκης: Unsplash / Pexels (ελεύθερη χρήση).</span>
                <span>Δεδομένα χάρτη: &copy; OpenStreetMap contributors μέσω Leaflet.js.</span>
            </div>
        </details>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php if (!empty($loadLeaflet)): ?>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
            crossorigin=""></script>
    <script src="js/map.js"></script>
<?php endif; ?>
<script src="js/validation.js"></script>
</body>
</html>