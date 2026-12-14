<?php
// Εργασία CN5006 Μαρία Ιουλία Γουναρίδη/ΑΜ:3238617
/**
 * Κατάλογος διαθέσιμων και μη αντιτύπων βιβλίων για Μέλη με δυνατότητα κράτησης
 *
 * @package Library_CN5006
 */

require_once __DIR__ . '/includes/bootstrap.php';

$auth->requireRole(ROLE_MEMBER);

$bookModel = new Book($conn);
$reservationModel = new Reservation($conn);

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'reserve') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $message = 'Μη έγκυρο αίτημα ασφαλείας. Παρακαλώ προσπαθήστε ξανά.';
        $messageType = 'danger';
    } else {
        $bookId = (int)($_POST['book_id'] ?? 0);
        $result = $reservationModel->create((int)$_SESSION['user_id'], $bookId);
        $message = $result['message'];
        $messageType = $result['success'] ? 'success' : 'danger';
    }
}

$search = cleanInput($_GET['search'] ?? '');
$category = cleanInput($_GET['category'] ?? '');

$books = $bookModel->getAll($search, $category);
$categories = $bookModel->getCategories();

$pageTitle = 'Κατάλογος Βιβλίων';
require_once __DIR__ . '/includes/header.php';
?>

<section class="mb-4">
    <h1 class="h3 fw-bold mb-3 section-heading">Κατάλογος Βιβλίων</h1>

    <?php if ($message !== ''): ?>
        <div class="alert alert-<?= e($messageType) ?> alert-dismissible fade show" role="alert">
            <?= e($message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Κλείσιμο"></button>
        </div>
    <?php endif; ?>

    <!-- Φίλτρα Αναζήτησης -->
    <div class="card lib-card mb-4">
        <div class="card-body p-3 p-md-4">
            <form method="get" action="books.php" class="row g-3 align-items-end">
                <div class="col-12 col-md-5">
                    <label for="search" class="form-label fw-semibold">Αναζήτηση</label>
                    <input type="text"
                           class="form-control"
                           id="search"
                           name="search"
                           value="<?= e($search) ?>"
                           placeholder="Τίτλος, συγγραφέας ή ISBN...">
                </div>
                <div class="col-12 col-md-4">
                    <label for="category" class="form-label fw-semibold">Κατηγορία</label>
                    <select class="form-select" id="category" name="category">
                        <option value="">Όλες οι κατηγορίες</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= e($cat) ?>" <?= $category === $cat ? 'selected' : '' ?>>
                                <?= e($cat) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12 col-md-3 d-grid d-sm-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">Αναζήτηση</button>
                    <?php if ($search !== '' || $category !== ''): ?>
                        <a href="books.php" class="btn btn-outline-primary">Καθαρισμός</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- Λίστα Βιβλίων -->
    <div class="card lib-card">
        <div class="card-body p-0">
            <?php if (empty($books)): ?>
                <div class="p-4 text-center text-muted">
                    Δεν βρέθηκαν αντίτυπα βιβλίων με τα επιλεγμένα κριτήρια.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#Αντίτυπο</th>
                                <th>Τίτλος</th>
                                <th>Συγγραφέας</th>
                                <th>Κατηγορία</th>
                                <th>ISBN</th>
                                <th>Έτος</th>
                                <th>Κατάσταση</th>
                                <th class="text-end">Ενέργεια</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($books as $book): ?>
                                <tr>
                                    <td class="text-muted small">#<?= e($book['id']) ?></td>
                                    <td class="fw-semibold"><?= e($book['title']) ?></td>
                                    <td><?= e($book['author']) ?></td>
                                    <td><?= e($book['category']) ?></td>
                                    <td class="small"><?= e($book['isbn']) ?></td>
                                    <td><?= $book['published_year'] ? e($book['published_year']) : '-' ?></td>
                                    <td><?= getBookStatusBadge($book['status']) ?></td>
                                    <td class="text-end">
                                        <?php if ((int)$book['is_available'] === 1): ?>
                                            <form method="post" action="books.php<?= ($search !== '' || $category !== '') ? '?' . http_build_query(['search' => $search, 'category' => $category]) : '' ?>" class="d-inline">
                                                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                                <input type="hidden" name="action" value="reserve">
                                                <input type="hidden" name="book_id" value="<?= e($book['id']) ?>">
                                                <button type="submit" class="btn btn-primary btn-sm">Κράτηση</button>
                                            </form>
                                        <?php else: ?>
                                            <span class="text-muted small">Μη διαθέσιμο</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>