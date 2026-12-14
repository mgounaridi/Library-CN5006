<?php
// Εργασία CN5006 Μαρία Ιουλία Γουναρίδη/ΑΜ:3238617
/**
 * Δημόσια αρχική σελίδα της Δημοτικής Βιβλιοθήκης
 * Περιλαμβάνει παρουσίαση υπηρεσιών, ωράριο λειτουργίας και διαδραστικό χάρτη Leaflet.js
 *
 * @package Library_CN5006
 */

require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Αρχική';
$loadLeaflet = true;
require_once __DIR__ . '/includes/header.php';
?>

<!-- Κεντρική ενότητα (Split-Box Hero) -->
<section class="split-box mb-5">
    <div class="split-illustration">
        <img src="pictures/arxiki.jpg" alt="Κυκλική αίθουσα με ράφια βιβλίων της Δημοτικής Βιβλιοθήκης">
    </div>
    <div class="split-content">
        <div class="brand-header">
            <img src="pictures/logo.png" alt="Λογότυπο Δημοτικής Βιβλιοθήκης">
            <h1 class="h2 fw-bold mb-0"><?= e(APP_NAME) ?></h1>
        </div>
        <p class="lead mb-3">
            Ανακαλύψτε τη συλλογή βιβλίων μας, κάντε ηλεκτρονική κράτηση από τον υπολογιστή ή το κινητό σας και παρακολουθήστε εύκολα τους δανεισμούς σας.
        </p>
        <p class="text-muted small mb-4">
            Εγγραφείτε ως Μέλος ή Βιβλιοθηκονόμος με τον ειδικό κωδικό της Διεύθυνσης για πλήρη πρόσβαση στις ηλεκτρονικές υπηρεσίες.
        </p>
        <div class="d-grid d-sm-flex gap-2">
            <?php if ($auth->isLoggedIn()): ?>
                <a href="dashboard.php" class="btn btn-primary px-4">Μετάβαση στο Dashboard</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-primary px-4">Σύνδεση</a>
                <a href="register.php" class="btn btn-outline-primary px-4">Εγγραφή Μέλους</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Οι Υπηρεσίες μας -->
<section class="mb-5">
    <h2 class="h4 fw-bold mb-4 section-heading">Οι Υπηρεσίες μας</h2>
    <div class="row g-4">
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card lib-card h-100">
                <img src="pictures/biblia.jpg" alt="Βιβλιοθήκη με πλούσια συλλογή βιβλίων" class="card-img-custom">
                <div class="card-body p-4">
                    <h3 class="h5 fw-bold mb-2">Ηλεκτρονικός Κατάλογος</h3>
                    <p class="text-muted mb-0">
                        Αναζητήστε τίτλους ανά συγγραφέα, κατηγορία ή ISBN και δείτε σε πραγματικό χρόνο ποια αντίτυπα είναι διαθέσιμα.
                    </p>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card lib-card h-100">
                <img src="pictures/books.jpg" alt="Σειρά βιβλίων έτοιμων για δανεισμό" class="card-img-custom">
                <div class="card-body p-4">
                    <h3 class="h5 fw-bold mb-2">Κρατήσεις &amp; Δανεισμοί</h3>
                    <p class="text-muted mb-0">
                        Κάντε άμεσα κράτηση για το αντίτυπο που επιθυμείτε και παρακολουθήστε τις ημερομηνίες επιστροφής από τον λογαριασμό σας.
                    </p>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-4">
            <div class="card lib-card h-100">
                <div class="card-body p-4 d-flex flex-column justify-content-center">
                    <h3 class="h5 fw-bold mb-3">Ωράριο &amp; Επικοινωνία</h3>
                    <ul class="list-unstyled mb-3">
                        <li class="mb-2"><strong>Δευτέρα - Παρασκευή:</strong> 09:00 - 20:00</li>
                        <li class="mb-2"><strong>Σάββατο:</strong> 10:00 - 14:00</li>
                        <li class="mb-2"><strong>Κυριακή:</strong> Κλειστά</li>
                        <li class="mb-2"><strong>Τηλέφωνο:</strong> 261 0 000 000</li>
                        <li class="mb-2"><strong>Email:</strong> info@library-app.gr</li>
                    </ul>
                    <p class="text-muted small mb-0">
                        Για εγγραφή απαιτείται ο ειδικός κωδικός που παρέχεται από τη Διεύθυνση της βιβλιοθήκης.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Διαδραστικός Χάρτης (συντεταγμένες από την PHP -> data-* -> js/map.js) -->
<section class="card lib-card mb-4">
    <div class="card-body p-4">
        <h2 class="h4 fw-bold mb-3 section-heading">Θα μας βρείτε εδώ</h2>
        <div id="library-map"
             data-lat="<?= e(LIBRARY_LAT) ?>"
             data-lng="<?= e(LIBRARY_LNG) ?>"
             data-zoom="<?= e(LIBRARY_ZOOM) ?>"
             data-popup="<?= e(LIBRARY_POPUP) ?>"></div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>