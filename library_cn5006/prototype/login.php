<?php
// Εργασία CN5006 Μαρία Ιουλία Γουναρίδη/ΑΜ:3238617
/**
 * Σελίδα σύνδεσης χρηστών (Μέλη και Βιβλιοθηκονόμοι)
 *
 * @package Library_CN5006
 */

require_once __DIR__ . '/includes/bootstrap.php';

if ($auth->isLoggedIn()) {
    redirect('dashboard.php');
}

$error = '';
$success = '';
$email = '';

if (isset($_GET['registered']) && $_GET['registered'] === '1') {
    $success = 'Η εγγραφή σας ολοκληρώθηκε με επιτυχία! Μπορείτε τώρα να συνδεθείτε.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Μη έγκυρο αίτημα ασφαλείας. Παρακαλώ προσπαθήστε ξανά.';
    } else {
        $email = cleanInput($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $result = $auth->login($email, $password);
        if ($result['success']) {
            redirect('dashboard.php');
        } else {
            $error = $result['message'];
        }
    }
}

$pageTitle = 'Σύνδεση';
require_once __DIR__ . '/includes/header.php';
?>

<section class="split-box my-3">
    <div class="split-illustration">
        <img src="pictures/sindesi.jpg" alt="Διάδρομος βιβλιοθήκης με θέα στο παράθυρο">
    </div>
    <div class="split-content">
        <div class="brand-header">
            <img src="pictures/logo.png" alt="Λογότυπο Δημοτικής Βιβλιοθήκης">
            <h1 class="h3 fw-bold mb-0">Σύνδεση Χρήστη</h1>
        </div>
        <p class="text-muted mb-4">Εισάγετε τα στοιχεία του λογαριασμού σας για πρόσβαση στις υπηρεσίες της βιβλιοθήκης.</p>

        <?php if ($success !== ''): ?>
            <div class="alert alert-success" role="alert"><?= e($success) ?></div>
        <?php endif; ?>

        <?php if ($error !== ''): ?>
            <div class="alert alert-danger" role="alert"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="post" action="login.php" id="loginForm" novalidate>
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">Email</label>
                <input type="email"
                       class="form-control"
                       id="email"
                       name="email"
                       value="<?= e($email) ?>"
                       placeholder="name@example.com"
                       required>
                <div class="invalid-feedback">Παρακαλώ εισάγετε μια έγκυρη διεύθυνση email.</div>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label fw-semibold">Κωδικός Πρόσβασης</label>
                <input type="password"
                       class="form-control"
                       id="password"
                       name="password"
                       required>
                <div class="invalid-feedback">Παρακαλώ εισάγετε τον κωδικό πρόσβασής σας.</div>
            </div>

            <div class="d-grid mb-3">
                <button type="submit" class="btn btn-primary">Είσοδος</button>
            </div>

            <p class="text-muted small mb-0 text-center">
                Δεν έχετε λογαριασμό; <a href="register.php" class="fw-semibold">Εγγραφή εδώ</a>
            </p>
        </form>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>