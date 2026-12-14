<?php
// Εργασία CN5006 Μαρία Ιουλία Γουναρίδη/ΑΜ:3238617
/**
 * Διαχείριση βιβλίων και φυσικών αντιτύπων (Προσθήκη, Επεξεργασία, Διαγραφή)
 * Προσβάσιμο αποκλειστικά από Βιβλιοθηκονόμους
 *
 * @package Library_CN5006
 */

require_once __DIR__ . '/includes/bootstrap.php';

$auth->requireRole(ROLE_LIBRARIAN);

$bookModel = new Book($conn);

$message = '';
$messageType = '';

// Προεπιλεγμένες τιμές φόρμας
$formData = [
    'id'             => 0,
    'title'          => '',
    'author'         => '',
    'isbn'           => '',
    'category'       => '',
    'published_year' => '',
];
$isEditMode = false;

// Φόρτωση αντιτύπου για επεξεργασία (GET)
if (isset($_GET['edit']) && ctype_digit((string)$_GET['edit'])) {
    $editBook = $bookModel->getById((int)$_GET['edit']);
    if ($editBook) {
        $isEditMode = true;
        $formData = [
            'id'             => (int)$editBook['id'],
            'title'          => $editBook['title'],
            'author'         => $editBook['author'],
            'isbn'           => $editBook['isbn'],
            'category'       => $editBook['category'],
            'published_year' => $editBook['published_year'] ?? '',
        ];
    }
}

// Επεξεργασία ενεργειών (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $message = 'Μη έγκυρο αίτημα ασφαλείας. Παρακαλώ προσπαθήστε ξανά.';
        $messageType = 'danger';
    } else {
        $action = $_POST['action'] ?? '';

        if ($action === 'create') {
            $result = $bookModel->create(
                $_POST['title'] ?? '',
                $_POST['author'] ?? '',
                $_POST['isbn'] ?? '',
                $_POST['category'] ?? '',
                $_POST['published_year'] ?? null
            );
            $message = $result['message'];
            $messageType = $result['success'] ? 'success' : 'danger';

            if (!$result['success']) {
                $formData = [
                    'id'             => 0,
                    'title'          => cleanInput($_POST['title'] ?? ''),
                    'author'         => cleanInput($_POST['author'] ?? ''),
                    'isbn'           => cleanInput($_POST['isbn'] ?? ''),
                    'category'       => cleanInput($_POST['category'] ?? ''),
                    'published_year' => cleanInput($_POST['published_year'] ?? ''),
                ];
            }
        } elseif ($action === 'update') {
            $id = (int)($_POST['book_id'] ?? 0);
            $result = $bookModel->update(
                $id,
                $_POST['title'] ?? '',
                $_POST['author'] ?? '',
                $_POST['isbn'] ?? '',
                $_POST['category'] ?? '',
                $_POST['published_year'] ?? null
            );
            $message = $result['message'];
            $messageType = $result['success'] ? 'success' : 'danger';

            if ($result['success']) {
                $isEditMode = false;
                $formData = [
                    'id'             => 0,
                    'title'          => '',
                    'author'         => '',
                    'isbn'           => '',
                    'category'       => '',
                    'published_year' => '',
                ];
            } else {
                $isEditMode = true;
                $formData = [
                    'id'             => $id,
                    'title'          => cleanInput($_POST['title'] ?? ''),
                    'author'         => cleanInput($_POST['author'] ?? ''),
                    'isbn'           => cleanInput($_POST['isbn'] ?? ''),
                    'category'       => cleanInput($_POST['category'] ?? ''),
                    'published_year' => cleanInput($_POST['published_year'] ?? ''),
                ];
            }
        } elseif ($action === 'delete') {
            $id = (int)($_POST['book_id'] ?? 0);
            $result = $bookModel->delete($id);
            $message = $result['message'];
            $messageType = $result['success'] ? 'success' : 'danger';
        }
    }
}

$search = cleanInput($_GET['search'] ?? '');
$books = $bookModel->getAll($search);

$pageTitle = 'Διαχείριση Βιβλίων';
require_once __DIR__ . '/includes/header.php';
?>

<section class="mb-4">
    <h1 class="h3 fw-bold mb-3 section-heading">Διαχείριση Βιβλίων &amp; Αντιτύπων</h1>

    <?php if ($message !== ''): ?>
        <div class="alert alert-<?= e($messageType) ?> alert-dismissible fade show" role="alert">
            <?= e($message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Κλείσιμο"></button>
        </div>
    <?php endif; ?>

    <!-- Φόρμα Καταχώρισης / Επεξεργασίας -->
    <div class="card lib-card mb-4">
        <div class="card-body p-3 p-md-4">
            <h2 class="h5 fw-bold mb-3">
                <?= $isEditMode ? 'Επεξεργασία Αντιτύπου #' . e($formData['id']) : 'Προσθήκη Νέου Αντιτύπου' ?>
            </h2>
            <form method="post" action="manage_books.php" novalidate>
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                <input type="hidden" name="action" value="<?= $isEditMode ? 'update' : 'create' ?>">
                <?php if ($isEditMode): ?>
                    <input type="hidden" name="book_id" value="<?= e($formData['id']) ?>">
                <?php endif; ?>

                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label for="title" class="form-label fw-semibold">Τίτλος Βιβλίου</label>
                        <input type="text"
                               class="form-control"
                               id="title"
                               name="title"
                               value="<?= e($formData['title']) ?>"
                               maxlength="200"
                               required>
                        <div class="invalid-feedback">Συμπληρώστε τον τίτλο του βιβλίου.</div>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="author" class="form-label fw-semibold">Συγγραφέας</label>
                        <input type="text"
                               class="form-control"
                               id="author"
                               name="author"
                               value="<?= e($formData['author']) ?>"
                               maxlength="150"
                               required>
                        <div class="invalid-feedback">Συμπληρώστε τον συγγραφέα.</div>
                    </div>
                    <div class="col-12 col-md-4">
                        <label for="isbn" class="form-label fw-semibold">ISBN</label>
                        <input type="text"
                               class="form-control"
                               id="isbn"
                               name="isbn"
                               value="<?= e($formData['isbn']) ?>"
                               placeholder="π.χ. 978-960-000-001"
                               maxlength="20"
                               required>
                        <div class="invalid-feedback">Συμπληρώστε έγκυρο ISBN.</div>
                    </div>
                    <div class="col-12 col-md-4">
                        <label for="category" class="form-label fw-semibold">Κατηγορία</label>
                        <input type="text"
                               class="form-control"
                               id="category"
                               name="category"
                               value="<?= e($formData['category']) ?>"
                               placeholder="π.χ. Λογοτεχνία, Πληροφορική"
                               maxlength="80"
                               required>
                        <div class="invalid-feedback">Συμπληρώστε την κατηγορία.</div>
                    </div>
                    <div class="col-12 col-md-4">
                        <label for="published_year" class="form-label fw-semibold">Έτος Έκδοσης (προαιρετικό)</label>
                        <input type="number"
                               class="form-control"
                               id="published_year"
                               name="published_year"
                               value="<?= e($formData['published_year']) ?>"
                               min="1000"
                               max="<?= (int)date('Y') + 1 ?>">
                    </div>
                </div>

                <div class="d-grid d-sm-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary px-4">
                        <?= $isEditMode ? 'Αποθήκευση Αλλαγών' : 'Καταχώριση Αντιτύπου' ?>
                    </button>
                    <?php if ($isEditMode): ?>
                        <a href="manage_books.php" class="btn btn-outline-primary">Ακύρωση Επεξεργασίας</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- Αναζήτηση & Πίνακας Βιβλίων -->
    <div class="card lib-card">
        <div class="card-body p-3 p-md-4 border-bottom">
            <form method="get" action="manage_books.php" class="row g-2 align-items-center">
                <div class="col-12 col-md-8">
                    <input type="text"
                           class="form-control"
                           name="search"
                           value="<?= e($search) ?>"
                           placeholder="Φιλτράρισμα με τίτλο, συγγραφέα ή ISBN...">
                </div>
                <div class="col-12 col-md-4 d-grid d-sm-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">Αναζήτηση</button>
                    <?php if ($search !== ''): ?>
                        <a href="manage_books.php" class="btn btn-outline-primary">Όλα</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <div class="card-body p-0">
            <?php if (empty($books)): ?>
                <div class="p-4 text-center text-muted">Δεν βρέθηκαν καταχωρημένα αντίτυπα.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#ID</th>
                                <th>Τίτλος</th>
                                <th>Συγγραφέας</th>
                                <th>Κατηγορία</th>
                                <th>ISBN</th>
                                <th>Έτος</th>
                                <th>Κατάσταση</th>
                                <th class="text-end">Ενέργειες</th>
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
                                    <td class="text-end text-nowrap">
                                        <a href="manage_books.php?edit=<?= e($book['id']) ?>"
                                           class="btn btn-outline-primary btn-sm me-1">
                                            Επεξεργασία
                                        </a>
                                        <form method="post" action="manage_books.php" class="d-inline"
                                              onsubmit="return confirm('Θέλετε σίγουρα να διαγράψετε το αντίτυπο #<?= e($book['id']) ?>;');">
                                            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="book_id" value="<?= e($book['id']) ?>">
                                            <button type="submit" class="btn btn-outline-danger btn-sm">Διαγραφή</button>
                                        </form>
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