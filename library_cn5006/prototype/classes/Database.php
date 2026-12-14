<?php
// Εργασία CN5006 Μαρία Ιουλία Γουναρίδη/ΑΜ:3238617
/**
 * Κλάση διαχείρισης σύνδεσης με τη βάση δεδομένων (PDO)
 *
 * @package Library_CN5006
 */

require_once __DIR__ . '/../includes/config.php';

class Database
{
    /** @var PDO|null Η ενεργή σύνδεση PDO */
    private $conn = null;

    /**
     * Δημιουργεί και επιστρέφει ασφαλή σύνδεση PDO με τη MariaDB/MySQL
     *
     * @return PDO
     */
    public function getConnection()
    {
        if ($this->conn !== null) {
            return $this->conn;
        }

        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $this->conn = new PDO($dsn, DB_USER, DB_PASS, $options);
            return $this->conn;
        } catch (PDOException $e) {
            error_log('Database connection error: ' . $e->getMessage());
            http_response_code(500);
            exit('Παρουσιάστηκε σφάλμα σύνδεσης με τη βάση δεδομένων.');
        }
    }
}
