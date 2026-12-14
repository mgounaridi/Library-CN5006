<?php
// Εργασία CN5006 Μαρία Ιουλία Γουναρίδη/ΑΜ:3238617
/**
 * Σελίδα εγγραφής νέου χρήστη με επιλογή ρόλου και ειδικό κωδικό βιβλιοθήκης
 *
 * @package Library_CN5006
 */

require_once __DIR__ . '/includes/bootstrap.php';

if ($auth->isLoggedIn()) {
    redirect('dashboard.php');
}

$error = '';
$username = '';
$email = '';
$roleId = ROLE_MEMBER;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Μη έγκυρο αίτημα ασφαλείας. Παρακαλώ προσπαθήστε ξανά.';
    } else {
        $username = cleanInput($_POST['username'] ?? '');
        $email = cleanInput($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        $roleId = (int)($_POST['role_id'] ?? 0);
        $specialCode = cleanInput($_POST['special_code'] ?? '');

        if ($password !== $confirmPassword) {
            $error = 'Οι κωδικοί πρόσβασης δεν ταιριάζουν.';
        } else {
            $result = $auth->register($username, $email, $password, $roleId, $specialCode);
            if ($result['success']) {
                redirect('login.php?registered=1');
            } else {
                $error = $result['message'];
            }
        }
    }
}

$pageTitle = 'Εγγραφή';
require_once __DIR__ . '/includes/header.php';
?>

<section class="split-box my-3">
    <div class="split-illustration">
        <img src="pictures/eggrafi.jpg" alt="Εσωτερικός χώρος βιβλιοθήκης με πολυώροφα ράφια">
    </div>
    <div class="split-content">
        <div class="brand-header">
            <img src="pictures/logo.png" alt="Λογότυπο Δημοτικής Βιβλιοθήκης">
            <h1 class="h3 fw-bold mb-0">Εγγραφή Χρήστη</h1>
        </div>
        <p class="text-muted mb-4">Δημιουργήστε λογαριασμό χρησιμοποιώντας τον ειδικό κωδικό που αντιστοιχεί στον ρόλο σας.</p>

        <?php if ($error !== ''): ?>
            <div class="alert alert-danger" role="alert"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="post" action="register.php" id="registerForm" novalidate>
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

            <div class="mb-3">
                <label for="username" class="form-label fw-semibold">Όνομα Χρήστη</label>
                <input type="text"
                       class="form-control"
                       id="username"
                       name="username"
                       value="<?= e($username) ?>"
                       minlength="3"
                       maxlength="50"
                       required>
                <div class="invalid-feedback">Το όνομα χρήστη πρέπει να έχει 3 έως 50 χαρακτήρες.</div>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">Email</label>
                <input type="email"
                       class="form-control"
                       id="email"
                       name="email"
                       value="<?= e($email) ?>"
                       maxlength="100"
                       required>
                <div class="invalid-feedback">Παρακαλώ εισάγετε μια έγκυρη διεύθυνση email.</div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-12 col-sm-6">
                    <label for="password" class="form-label fw-semibold">Κωδικός Πρόσβασης</label>
                    <input type="password"
                           class="form-control"
                           id="password"
                           name="password"
                           minlength="6"
                           required>
                    <div class="invalid-feedback">Τουλάχιστον 6 χαρακτήρες.</div>
                </div>
                <div class="col-12 col-sm-6">
                    <label for="confirm_password" class="form-label fw-semibold">Επιβεβαίωση Κωδικού</label>
                    <input type="password"
                           class="form-control"
                           id="confirm_password"
                           name="confirm_password"
                           minlength="6"
                           required>
                    <div class="invalid-feedback">Οι δύο κωδικοί πρέπει να ταιριάζουν.</div>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-12 col-sm-6">
                    <label for="role_id" class="form-label fw-semibold">Ρόλος Χρήστη</label>
                    <select class="form-select" id="role_id" name="role_id" required>
                        <option value="<?= ROLE_MEMBER ?>" <?= $roleId === ROLE_MEMBER ? 'selected' : '' ?>>Μέλος Βιβλιοθήκης</option>
                        <option value="<?= ROLE_LIBRARIAN ?>" <?= $roleId === ROLE_LIBRARIAN ? 'selected' : '' ?>>Βιβλιοθηκονόμος</option>
                    </select>
                </div>
                <div class="col-12 col-sm-6">
                    <label for="special_code" class="form-label fw-semibold">Ειδικός Κωδικός</label>
                    <input type="text"
                           class="form-control"
                           id="special_code"
                           name="special_code"
                           placeholder="π.χ. MEMB2026"
                           required>
                    <div class="invalid-feedback">Συμπληρώστε τον ειδικό κωδικό εγγραφής.</div>
                </div>
            </div>

            <div class="d-grid mb-3">
                <button type="submit" class="btn btn-primary">Ολοκλήρωση Εγγραφής</button>
            </div>

            <p class="text-muted small mb-0 text-center">
                Έχετε ήδη λογαριασμό; <a href="login.php" class="fw-semibold">Σύνδεση εδώ</a>
            </p>
        </form>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>