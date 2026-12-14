<?php
// Εργασία CN5006 Μαρία Ιουλία Γουναρίδη/ΑΜ:3238617
/**
 * Προβολή ενεργών και ολοκληρωμένων δανεισμών του συνδεδεμένου μέλους
 *
 * @package Library_CN5006
 */

require_once __DIR__ . '/includes/bootstrap.php';

$auth->requireRole(ROLE_MEMBER);

$loanModel = new Loan($conn);
$loans = $loanModel->getByUser((int)$_SESSION['user_id']);

$pageTitle = 'Οι Δανεισμοί μου';
require_once __DIR__ . '/includes/header.php';
?>

<section class="mb-4">
    <h1 class="h3 fw-bold mb-3 section-heading">Οι Δανεισμοί μου</h1>

    <div class="card lib-card">
        <div class="card-body p-0">
            <?php if (empty($loans)): ?>
                <div class="p-4 text-center text-muted">
                    Δεν υπάρχει ακόμη ιστορικό δανεισμών στον λογαριασμό σας.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#Δανεισμός</th>
                                <th>Βιβλίο (Αντίτυπο)</th>
                                <th>Συγγραφέας</th>
                                <th>Ημ/νία Δανεισμού</th>
                                <th>Προθεσμία Επιστροφής</th>
                                <th>Ημ/νία Επιστροφής</th>
                                <th>Κατάσταση</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($loans as $loan): ?>
                                <tr>
                                    <td class="text-muted small">#<?= e($loan['id']) ?></td>
                                    <td class="fw-semibold">
                                        <?= e($loan['title']) ?>
                                        <span class="text-muted small">(#<?= e($loan['book_id']) ?>)</span>
                                    </td>
                                    <td><?= e($loan['author']) ?></td>
                                    <td><?= e(date('d/m/Y', strtotime($loan['loan_date']))) ?></td>
                                    <td class="<?= $loan['status'] === 'overdue' ? 'text-danger fw-bold' : '' ?>">
                                        <?= e(date('d/m/Y', strtotime($loan['due_date']))) ?>
                                    </td>
                                    <td>
                                        <?= $loan['return_date'] ? e(date('d/m/Y', strtotime($loan['return_date']))) : '-' ?>
                                    </td>
                                    <td><?= getLoanStatusBadge($loan['status']) ?></td>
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