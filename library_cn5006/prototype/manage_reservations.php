<?php
// Εργασία CN5006 Μαρία Ιουλία Γουναρίδη/ΑΜ:3238617
/**
 * Διαχείριση κρατήσεων όλων των μελών: μετατροπή σε δανεισμό ή ακύρωση
 * Προσβάσιμο αποκλειστικά από Βιβλιοθηκονόμους
 *
 * @package Library_CN5006
 */

require_once __DIR__ . '/includes/bootstrap.php';

$auth->requireRole(ROLE_LIBRARIAN);

$reservationModel = new Reservation($conn);
$loanModel = new Loan($conn);

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $message = 'Μη έγκυρο αίτημα ασφαλείας. Παρακαλώ προσπαθήστε ξανά.';
        $messageType = 'danger';
    } else {
        $action = $_POST['action'] ?? '';
        $reservationId = (int)($_POST['reservation_id'] ?? 0);

        if ($action === 'convert_to_loan') {
            $dueDate = cleanInput($_POST['due_date'] ?? '');
            $result = $loanModel->createFromReservation($reservationId, $dueDate !== '' ? $dueDate : null);
            $message = $result['message'];
            $messageType = $result['success'] ? 'success' : 'danger';
        } elseif ($action === 'cancel') {
            $result = $reservationModel->cancel($reservationId, (int)$_SESSION['user_id'], true);
            $message = $result['message'];
            $messageType = $result['success'] ? 'success' : 'danger';
        }
    }
}

$statusFilter = cleanInput($_GET['status'] ?? '');
$reservations = $reservationModel->getAll($statusFilter);
$defaultDueDate = date('Y-m-d', strtotime('+14 days'));
$todayDate = date('Y-m-d');

$pageTitle = 'Κρατήσεις Μελών';
require_once __DIR__ . '/includes/header.php';
?>

<section class="mb-4">
    <h1 class="h3 fw-bold mb-3 section-heading">Διαχείριση Κρατήσεων Μελών</h1>

    <?php if ($message !== ''): ?>
        <div class="alert alert-<?= e($messageType) ?> alert-dismissible fade show" role="alert">
            <?= e($message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Κλείσιμο"></button>
        </div>
    <?php endif; ?>

    <!-- Φίλτρο Κατάστασης -->
    <div class="d-flex flex-wrap gap-2 mb-3">
        <a href="manage_reservations.php" class="btn btn-sm <?= $statusFilter === '' ? 'btn-primary' : 'btn-outline-primary' ?>">Όλες</a>
        <a href="manage_reservations.php?status=active" class="btn btn-sm <?= $statusFilter === 'active' ? 'btn-primary' : 'btn-outline-primary' ?>">Ενεργές</a>
        <a href="manage_reservations.php?status=completed" class="btn btn-sm <?= $statusFilter === 'completed' ? 'btn-primary' : 'btn-outline-primary' ?>">Ολοκληρωμένες</a>
        <a href="manage_reservations.php?status=cancelled" class="btn btn-sm <?= $statusFilter === 'cancelled' ? 'btn-primary' : 'btn-outline-primary' ?>">Ακυρωμένες</a>
    </div>

    <div class="card lib-card">
        <div class="card-body p-0">
            <?php if (empty($reservations)): ?>
                <div class="p-4 text-center text-muted">Δεν βρέθηκαν κρατήσεις για το επιλεγμένο φίλτρο.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#ID</th>
                                <th>Μέλος</th>
                                <th>Βιβλίο (Αντίτυπο)</th>
                                <th>Ημ/νία Κράτησης</th>
                                <th>Κατάσταση</th>
                                <th class="text-end">Ενέργειες</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($reservations as $res): ?>
                                <tr>
                                    <td class="text-muted small">#<?= e($res['id']) ?></td>
                                    <td>
                                        <div class="fw-semibold"><?= e($res['username']) ?></div>
                                        <div class="text-muted small"><?= e($res['email']) ?></div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold"><?= e($res['title']) ?></div>
                                        <div class="text-muted small"><?= e($res['author']) ?> • Αντίτυπο #<?= e($res['book_id']) ?></div>
                                    </td>
                                    <td><?= e(date('d/m/Y H:i', strtotime($res['reserved_at']))) ?></td>
                                    <td><?= getReservationStatusBadge($res['status']) ?></td>
                                    <td class="text-end">
                                        <?php if ($res['status'] === 'active'): ?>
                                            <div class="d-flex flex-wrap justify-content-end align-items-center gap-2">
                                                <form method="post" action="manage_reservations.php<?= $statusFilter !== '' ? '?status=' . urlencode($statusFilter) : '' ?>" class="d-flex align-items-center gap-1">
                                                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                                    <input type="hidden" name="action" value="convert_to_loan">
                                                    <input type="hidden" name="reservation_id" value="<?= e($res['id']) ?>">
                                                    <input type="date"
                                                           name="due_date"
                                                           value="<?= e($defaultDueDate) ?>"
                                                           min="<?= e($todayDate) ?>"
                                                           class="form-control form-control-sm"
                                                           style="width: auto; min-height: 36px;"
                                                           title="Προθεσμία επιστροφής"
                                                           required>
                                                    <button type="submit" class="btn btn-primary btn-sm text-nowrap">Δανεισμός</button>
                                                </form>
                                                <form method="post" action="manage_reservations.php<?= $statusFilter !== '' ? '?status=' . urlencode($statusFilter) : '' ?>"
                                                      onsubmit="return confirm('Θέλετε σίγουρα να ακυρώσετε την κράτηση #<?= e($res['id']) ?>;');">
                                                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                                    <input type="hidden" name="action" value="cancel">
                                                    <input type="hidden" name="reservation_id" value="<?= e($res['id']) ?>">
                                                    <button type="submit" class="btn btn-outline-danger btn-sm">Ακύρωση</button>
                                                </form>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-muted small">-</span>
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