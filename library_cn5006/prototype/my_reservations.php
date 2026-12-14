<?php
// Εργασία CN5006 Μαρία Ιουλία Γουναρίδη/ΑΜ:3238617
/**
 * Προβολή ιστορικού κρατήσεων του συνδεδεμένου μέλους και δυνατότητα ακύρωσης ενεργών κρατήσεων
 *
 * @package Library_CN5006
 */

require_once __DIR__ . '/includes/bootstrap.php';

$auth->requireRole(ROLE_MEMBER);

$reservationModel = new Reservation($conn);
$userId = (int)$_SESSION['user_id'];

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'cancel') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $message = 'Μη έγκυρο αίτημα ασφαλείας. Παρακαλώ προσπαθήστε ξανά.';
        $messageType = 'danger';
    } else {
        $reservationId = (int)($_POST['reservation_id'] ?? 0);
        $result = $reservationModel->cancel($reservationId, $userId, false);
        $message = $result['message'];
        $messageType = $result['success'] ? 'success' : 'danger';
    }
}

$reservations = $reservationModel->getByUser($userId);

$pageTitle = 'Οι Κρατήσεις μου';
require_once __DIR__ . '/includes/header.php';
?>

<section class="mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h3 fw-bold mb-0 section-heading">Οι Κρατήσεις μου</h1>
        <a href="books.php" class="btn btn-primary btn-sm">Νέα Κράτηση από Κατάλογο</a>
    </div>

    <?php if ($message !== ''): ?>
        <div class="alert alert-<?= e($messageType) ?> alert-dismissible fade show" role="alert">
            <?= e($message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Κλείσιμο"></button>
        </div>
    <?php endif; ?>

    <div class="card lib-card">
        <div class="card-body p-0">
            <?php if (empty($reservations)): ?>
                <div class="p-4 text-center text-muted">
                    Δεν έχετε πραγματοποιήσει ακόμη καμία κράτηση.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#Κράτηση</th>
                                <th>Βιβλίο (Αντίτυπο)</th>
                                <th>Συγγραφέας</th>
                                <th>ISBN</th>
                                <th>Ημερομηνία Κράτησης</th>
                                <th>Κατάσταση</th>
                                <th class="text-end">Ενέργεια</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($reservations as $res): ?>
                                <tr>
                                    <td class="text-muted small">#<?= e($res['id']) ?></td>
                                    <td class="fw-semibold">
                                        <?= e($res['title']) ?>
                                        <span class="text-muted small">(#<?= e($res['book_id']) ?>)</span>
                                    </td>
                                    <td><?= e($res['author']) ?></td>
                                    <td class="small"><?= e($res['isbn']) ?></td>
                                    <td><?= e(date('d/m/Y H:i', strtotime($res['reserved_at']))) ?></td>
                                    <td><?= getReservationStatusBadge($res['status']) ?></td>
                                    <td class="text-end">
                                        <?php if ($res['status'] === 'active'): ?>
                                            <form method="post" action="my_reservations.php" class="d-inline"
                                                  onsubmit="return confirm('Είστε βέβαιοι ότι θέλετε να ακυρώσετε αυτή την κράτηση;');">
                                                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                                <input type="hidden" name="action" value="cancel">
                                                <input type="hidden" name="reservation_id" value="<?= e($res['id']) ?>">
                                                <button type="submit" class="btn btn-outline-danger btn-sm">Ακύρωση</button>
                                            </form>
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