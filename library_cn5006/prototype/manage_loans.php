<?php
// Εργασία CN5006 Μαρία Ιουλία Γουναρίδη/ΑΜ:3238617
/**
 * Διαχείριση δανεισμών και καταχώριση επιστροφών (συμπεριλαμβανομένου άμεσου δανεισμού)
 * Προσβάσιμο αποκλειστικά από Βιβλιοθηκονόμους
 *
 * @package Library_CN5006
 */

require_once __DIR__ . '/includes/bootstrap.php';

$auth->requireRole(ROLE_LIBRARIAN);

$loanModel = new Loan($conn);
$bookModel = new Book($conn);

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $message = 'Μη έγκυρο αίτημα ασφαλείας. Παρακαλώ προσπαθήστε ξανά.';
        $messageType = 'danger';
    } else {
        $action = $_POST['action'] ?? '';

        if ($action === 'create_direct') {
            $memberId = (int)($_POST['user_id'] ?? 0);
            $bookId = (int)($_POST['book_id'] ?? 0);
            $dueDate = cleanInput($_POST['due_date'] ?? '');

            $result = $loanModel->createDirect($memberId, $bookId, $dueDate !== '' ? $dueDate : null);
            $message = $result['message'];
            $messageType = $result['success'] ? 'success' : 'danger';
        } elseif ($action === 'mark_returned') {
            $loanId = (int)($_POST['loan_id'] ?? 0);
            $result = $loanModel->markReturned($loanId);
            $message = $result['message'];
            $messageType = $result['success'] ? 'success' : 'danger';
        }
    }
}

// Φόρτωση μελών για τη φόρμα άμεσου δανεισμού
$membersStmt = $conn->prepare('SELECT id, username, email FROM users WHERE role_id = ? ORDER BY username ASC');
$membersStmt->execute([ROLE_MEMBER]);
$members = $membersStmt->fetchAll();

// Φόρτωση μόνο διαθέσιμων αντιτύπων για τη φόρμα άμεσου δανεισμού
$availableBooks = array_filter($bookModel->getAll(), function ($b) {
    return (int)$b['is_available'] === 1;
});

$statusFilter = cleanInput($_GET['status'] ?? '');
$loans = $loanModel->getAll($statusFilter);
$defaultDueDate = date('Y-m-d', strtotime('+14 days'));
$todayDate = date('Y-m-d');

$pageTitle = 'Δανεισμοί & Επιστροφές';
require_once __DIR__ . '/includes/header.php';
?>

<section class="mb-4">
    <h1 class="h3 fw-bold mb-3 section-heading">Διαχείριση Δανεισμών &amp; Επιστροφών</h1>

    <?php if ($message !== ''): ?>
        <div class="alert alert-<?= e($messageType) ?> alert-dismissible fade show" role="alert">
            <?= e($message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Κλείσιμο"></button>
        </div>
    <?php endif; ?>

    <!-- Φόρμα Άμεσου Δανεισμού -->
    <div class="card lib-card mb-4">
        <div class="card-body p-3 p-md-4">
            <h2 class="h5 fw-bold mb-3">Νέος Άμεσος Δανεισμός (χωρίς κράτηση)</h2>
            <form method="post" action="manage_loans.php" class="row g-3 align-items-end" novalidate>
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                <input type="hidden" name="action" value="create_direct">

                <div class="col-12 col-md-4">
                    <label for="user_id" class="form-label fw-semibold">Μέλος</label>
                    <select class="form-select" id="user_id" name="user_id" required>
                        <option value="">Επιλέξτε μέλος...</option>
                        <?php foreach ($members as $member): ?>
                            <option value="<?= e($member['id']) ?>">
                                <?= e($member['username']) ?> (<?= e($member['email']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback">Επιλέξτε μέλος.</div>
                </div>

                <div class="col-12 col-md-4">
                    <label for="book_id" class="form-label fw-semibold">Διαθέσιμο Αντίτυπο</label>
                    <select class="form-select" id="book_id" name="book_id" required>
                        <option value="">Επιλέξτε διαθέσιμο βιβλίο...</option>
                        <?php foreach ($availableBooks as $book): ?>
                            <option value="<?= e($book['id']) ?>">
                                #<?= e($book['id']) ?> - <?= e($book['title']) ?> (<?= e($book['author']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback">Επιλέξτε διαθέσιμο αντίτυπο.</div>
                </div>

                <div class="col-12 col-md-2">
                    <label for="due_date" class="form-label fw-semibold">Προθεσμία</label>
                    <input type="date"
                           class="form-control"
                           id="due_date"
                           name="due_date"
                           value="<?= e($defaultDueDate) ?>"
                           min="<?= e($todayDate) ?>"
                           required>
                </div>

                <div class="col-12 col-md-2 d-grid">
                    <button type="submit" class="btn btn-primary" <?= empty($availableBooks) || empty($members) ? 'disabled' : '' ?>>
                        Καταχώριση
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Φίλτρο Κατάστασης Δανεισμών -->
    <div class="d-flex flex-wrap gap-2 mb-3">
        <a href="manage_loans.php" class="btn btn-sm <?= $statusFilter === '' ? 'btn-primary' : 'btn-outline-primary' ?>">Όλοι</a>
        <a href="manage_loans.php?status=active" class="btn btn-sm <?= $statusFilter === 'active' ? 'btn-primary' : 'btn-outline-primary' ?>">Ενεργοί</a>
        <a href="manage_loans.php?status=overdue" class="btn btn-sm <?= $statusFilter === 'overdue' ? 'btn-primary' : 'btn-outline-primary' ?>">Εκπρόθεσμοι</a>
        <a href="manage_loans.php?status=returned" class="btn btn-sm <?= $statusFilter === 'returned' ? 'btn-primary' : 'btn-outline-primary' ?>">Επιστράφηκαν</a>
    </div>

    <!-- Πίνακας Δανεισμών -->
    <div class="card lib-card">
        <div class="card-body p-0">
            <?php if (empty($loans)): ?>
                <div class="p-4 text-center text-muted">Δεν βρέθηκαν δανεισμοί για το επιλεγμένο φίλτρο.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#ID</th>
                                <th>Μέλος</th>
                                <th>Βιβλίο (Αντίτυπο)</th>
                                <th>Δανεισμός</th>
                                <th>Προθεσμία</th>
                                <th>Επιστροφή</th>
                                <th>Κατάσταση</th>
                                <th class="text-end">Ενέργεια</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($loans as $loan): ?>
                                <tr>
                                    <td class="text-muted small">#<?= e($loan['id']) ?></td>
                                    <td>
                                        <div class="fw-semibold"><?= e($loan['username']) ?></div>
                                        <div class="text-muted small"><?= e($loan['email']) ?></div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold"><?= e($loan['title']) ?></div>
                                        <div class="text-muted small"><?= e($loan['author']) ?> • Αντίτυπο #<?= e($loan['book_id']) ?></div>
                                    </td>
                                    <td><?= e(date('d/m/Y', strtotime($loan['loan_date']))) ?></td>
                                    <td class="<?= $loan['status'] === 'overdue' ? 'text-danger fw-bold' : '' ?>">
                                        <?= e(date('d/m/Y', strtotime($loan['due_date']))) ?>
                                    </td>
                                    <td>
                                        <?= $loan['return_date'] ? e(date('d/m/Y', strtotime($loan['return_date']))) : '-' ?>
                                    </td>
                                    <td><?= getLoanStatusBadge($loan['status']) ?></td>
                                    <td class="text-end">
                                        <?php if ($loan['return_date'] === null): ?>
                                            <form method="post" action="manage_loans.php<?= $statusFilter !== '' ? '?status=' . urlencode($statusFilter) : '' ?>" class="d-inline"
                                                  onsubmit="return confirm('Επιβεβαιώνετε την επιστροφή του αντιτύπου #<?= e($loan['book_id']) ?>;');">
                                                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                                <input type="hidden" name="action" value="mark_returned">
                                                <input type="hidden" name="loan_id" value="<?= e($loan['id']) ?>">
                                                <button type="submit" class="btn btn-success btn-sm text-nowrap">Επιστροφή</button>
                                            </form>
                                        <?php else: ?>
                                            <span class="text-muted small">Ολοκληρώθηκε</span>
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