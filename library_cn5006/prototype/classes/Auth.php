<?php
// Εργασία CN5006 Μαρία Ιουλία Γουναρίδη/ΑΜ:3238617
/**
 * Κλάση διαχείρισης αυθεντικοποίησης (Authentication) και ελέγχου ρόλων (RBAC)
 *
 * @package Library_CN5006
 */

class Auth
{
    /** @var PDO Η ενεργή σύνδεση με τη βάση δεδομένων */
    private $conn;

    /**
     * Αρχικοποιεί την κλάση με τη σύνδεση PDO
     *
     * @param PDO $conn Αντικείμενο σύνδεσης PDO
     */
    public function __construct(PDO $conn)
    {
        $this->conn = $conn;
    }

    /**
     * Εγγράφει νέο χρήστη αφού ελέγξει τα στοιχεία και τον ειδικό κωδικό ρόλου
     *
     * @param string $username Όνομα χρήστη
     * @param string $email Διεύθυνση email
     * @param string $password Κωδικός πρόσβασης (απλό κείμενο πριν το hash)
     * @param int $roleId Αναγνωριστικό ρόλου (1 = Μέλος, 2 = Βιβλιοθηκονόμος)
     * @param string $specialCode Ειδικός κωδικός εγγραφής βιβλιοθήκης
     * @return array ['success' => bool, 'message' => string]
     */
    public function register($username, $email, $password, $roleId, $specialCode)
    {
        $username = cleanInput($username);
        $email = cleanInput($email);
        $roleId = (int)$roleId;
        $specialCode = cleanInput($specialCode);

        if ($username === '' || $email === '' || $password === '' || $roleId === 0 || $specialCode === '') {
            return ['success' => false, 'message' => 'Παρακαλώ συμπληρώστε όλα τα υποχρεωτικά πεδία.'];
        }

        if (mb_strlen($username, 'UTF-8') < 3 || mb_strlen($username, 'UTF-8') > 50) {
            return ['success' => false, 'message' => 'Το όνομα χρήστη πρέπει να έχει 3 έως 50 χαρακτήρες.'];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
            return ['success' => false, 'message' => 'Παρακαλώ εισάγετε μια έγκυρη διεύθυνση email.'];
        }

        if (mb_strlen($password, 'UTF-8') < 6) {
            return ['success' => false, 'message' => 'Ο κωδικός πρόσβασης πρέπει να έχει τουλάχιστον 6 χαρακτήρες.'];
        }

        if ($roleId !== ROLE_MEMBER && $roleId !== ROLE_LIBRARIAN) {
            return ['success' => false, 'message' => 'Μη έγκυρη επιλογή ρόλου χρήστη.'];
        }

        $expectedCode = ($roleId === ROLE_MEMBER) ? REG_CODE_MEMBER : REG_CODE_LIBRARIAN;
        if (!hash_equals($expectedCode, $specialCode)) {
            return ['success' => false, 'message' => 'Ο ειδικός κωδικός δεν αντιστοιχεί στον ρόλο που επιλέξατε.'];
        }

        // Έλεγχος μοναδικότητας username και email
        $checkStmt = $this->conn->prepare('SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1');
        $checkStmt->execute([$username, $email]);
        if ($checkStmt->fetch()) {
            return ['success' => false, 'message' => 'Το όνομα χρήστη ή το email χρησιμοποιείται ήδη.'];
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $insertStmt = $this->conn->prepare(
            'INSERT INTO users (username, email, password_hash, role_id) VALUES (?, ?, ?, ?)'
        );
        $insertStmt->execute([$username, $email, $passwordHash, $roleId]);

        return ['success' => true, 'message' => 'Η εγγραφή ολοκληρώθηκε με επιτυχία!'];
    }

    /**
     * Επαληθεύει τα στοιχεία σύνδεσης και δημιουργεί ασφαλές PHP session
     *
     * @param string $email Διεύθυνση email χρήστη
     * @param string $password Κωδικός πρόσβασης
     * @return array ['success' => bool, 'message' => string]
     */
    public function login($email, $password)
    {
        $email = cleanInput($email);

        if ($email === '' || $password === '') {
            return ['success' => false, 'message' => 'Παρακαλώ συμπληρώστε email και κωδικό πρόσβασης.'];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Παρακαλώ εισάγετε έγκυρο email.'];
        }

        $stmt = $this->conn->prepare(
            'SELECT id, username, password_hash, role_id FROM users WHERE email = ? LIMIT 1'
        );
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            return ['success' => false, 'message' => 'Λάθος email ή κωδικός πρόσβασης.'];
        }

        startSession();
        session_regenerate_id(true);

        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role_id'] = (int)$user['role_id'];

        return ['success' => true, 'message' => 'Επιτυχής σύνδεση.'];
    }

    /**
     * Καταστρέφει το session και αποσυνδέει τον χρήστη
     *
     * @return void
     */
    public function logout()
    {
        startSession();
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
    }

    /**
     * Ελέγχει αν υπάρχει ενεργός συνδεδεμένος χρήστης
     *
     * @return bool
     */
    public function isLoggedIn()
    {
        startSession();
        return !empty($_SESSION['user_id']) && !empty($_SESSION['role_id']);
    }

    /**
     * Επιστρέφει το role_id του συνδεδεμένου χρήστη
     *
     * @return int|null
     */
    public function getRoleId()
    {
        startSession();
        return isset($_SESSION['role_id']) ? (int)$_SESSION['role_id'] : null;
    }

    /**
     * Ελέγχει αν ο χρήστης έχει ρόλο Μέλους
     *
     * @return bool
     */
    public function isMember()
    {
        return $this->isLoggedIn() && $this->getRoleId() === ROLE_MEMBER;
    }

    /**
     * Ελέγχει αν ο χρήστης έχει ρόλο Βιβλιοθηκονόμου
     *
     * @return bool
     */
    public function isLibrarian()
    {
        return $this->isLoggedIn() && $this->getRoleId() === ROLE_LIBRARIAN;
    }

    /**
     * Απαιτεί ενεργή σύνδεση διαφορετικά ανακατευθύνει στο login.php
     *
     * @return void
     */
    public function requireLogin()
    {
        if (!$this->isLoggedIn()) {
            redirect('login.php');
        }
    }

    /**
     * Απαιτεί συγκεκριμένο ρόλο σε διαφορετική περίπτωση επιστρέφει HTTP 403
     *
     * @param int $requiredRoleId Ο απαιτούμενος ρόλος (ROLE_MEMBER ή ROLE_LIBRARIAN)
     * @return void
     */
    public function requireRole($requiredRoleId)
    {
        $this->requireLogin();

        if ((int)$_SESSION['role_id'] !== (int)$requiredRoleId) {
            http_response_code(403);
            $pageTitle = 'Forbidden Action';
            require __DIR__ . '/../includes/header.php';
            require __DIR__ . '/../includes/forbidden.php';
            require __DIR__ . '/../includes/footer.php';
            exit;
        }
    }
}
