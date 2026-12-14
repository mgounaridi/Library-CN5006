<?php
// Εργασία CN5006 Μαρία Ιουλία Γουναρίδη/ΑΜ:3238617
/**
 * Κεντρικός πίνακας ελέγχου (Dashboard) προσαρμοσμένος στον ρόλο του χρήστη (RBAC)
 *
 * @package Library_CN5006
 */

require_once __DIR__ . '/includes/bootstrap.php';

$auth->requireLogin();

$isLibrarian = $auth->isLibrarian();
$userId = (int)$_SESSION['user_id'];
$username = $_SESSION['username'];

$bookModel = new Book($conn);
$reservationModel = new Reservation($conn);
$loanModel = new Loan($conn);

$allBooks = $bookModel->getAll();
$availableCount = 0;
foreach ($allBooks as $b) {
    if ((int)$b['is_available'] === 1) {
        $availableCount++;
    }
}

if ($isLibrarian) {
    $activeReservations = count($reservationModel->getAll('active'));
    $activeLoans = count($loanModel->getAll('active')) + count($loanModel->getAll('overdue'));
    $roleLabel = 'Βιβλιοθηκονόμος';
    $heroImage = 'pictures/dashboardBiblioth.jpg';
    $heroAlt = 'Κεντρική αίθουσα διαχείρισης της Δημοτικής Βιβλιοθήκης';
} else {
    $myReservations = $reservationModel->getByUser($userId);
    $activeReservations = 0;
    foreach ($myReservations as $r) {
        if ($r['status'] === 'active') {
            $activeReservations++;
        }
    }
    $myLoans = $loanModel->getByUser($userId);
    $activeLoans = 0;
    foreach ($myLoans as $l) {
        if ($l['status'] !== 'returned') {
            $activeLoans++;
        }
    }
    $roleLabel = 'Μέλος Βιβλιοθήκης';
    $heroImage = 'pictures/dashboardMelous.jpg';
    $heroAlt = 'Χώρος ανάγνωσης μελών της Δημοτικής Βιβλιοθήκης';
}

$pageTitle = 'Dashboard';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Προσωποποιημένο Split-Box Dashboard -->
<section class="split-box mb-4">
    <div class="split-illustration">
        <img src="<?= e($heroImage) ?>" alt="<?= e($heroAlt) ?>">
    </div>
    <div class="split-content">
        <div class="brand-header">
            <img src="pictures/logo.png" alt="Λογότυπο Δημοτικής Βιβλιοθήκης">
            <div>
                <span class="badge bg-secondary mb-1"><?= e($roleLabel) ?></span>
                <h1 class="h3 fw-bold mb-0">Καλώς ήρθατε, <?= e($username) ?></h1>
            </div>
        </div>
        <p class="text-muted mb-4">
            <?php if ($isLibrarian): ?>
                Από τον πίνακα διαχείρισης μπορείτε να καταχωρείτε νέα αντίτυπα βιβλίων, να εγκρίνετε κρατήσεις μελών και να καταγράφετε επιστροφές δανεισμών.
            <?php else: ?>
                Περιηγηθείτε στον διαθέσιμο κατάλογο της βιβλιοθήκης, διαχειριστείτε τις ενεργές κρατήσεις σας και ελέγξτε τις ημερομηνίες επιστροφής των δανεισμών σας.
            <?php endif; ?>
        </p>
        <div class="d-grid d-sm-flex flex-wrap gap-2">
            <?php if ($isLibrarian): ?>
                <a href="manage_books.php" class="btn btn-primary">Διαχείριση Βιβλίων</a>
                <a href="manage_reservations.php" class="btn btn-outline-primary">Κρατήσεις Μελών</a>
                <a href="manage_loans.php" class="btn btn-outline-primary">Δανεισμοί &amp; Επιστροφές</a>
            <?php else: ?>
                <a href="books.php" class="btn btn-primary">Κατάλογος Βιβλίων</a>
                <a href="my_reservations.php" class="btn btn-outline-primary">Οι Κρατήσεις μου</a>
                <a href="my_loans.php" class="btn btn-outline-primary">Οι Δανεισμοί μου</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Συνοπτικά Στατιστικά -->
<section class="mb-4">
    <h2 class="h4 fw-bold mb-3 section-heading">Σύνοψη Λογαριασμού</h2>
    <div class="row g-3">
        <div class="col-12 col-md-4">
            <div class="card lib-card h-100 text-center p-4">
                <p class="text-muted mb-1">Διαθέσιμα Αντίτυπα</p>
                <p class="display-6 fw-bold mb-0"><?= e($availableCount) ?> / <?= e(count($allBooks)) ?></p>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card lib-card h-100 text-center p-4">
                <p class="text-muted mb-1"><?= $isLibrarian ? 'Ενεργές Κρατήσεις Μελών' : 'Ενεργές Κρατήσεις μου' ?></p>
                <p class="display-6 fw-bold mb-0"><?= e($activeReservations) ?></p>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card lib-card h-100 text-center p-4">
                <p class="text-muted mb-1"><?= $isLibrarian ? 'Ανοιχτοί Δανεισμοί' : 'Ενεργοί Δανεισμοί μου' ?></p>
                <p class="display-6 fw-bold mb-0"><?= e($activeLoans) ?></p>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>