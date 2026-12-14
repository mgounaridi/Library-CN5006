<?php
// Εργασία CN5006 Μαρία Ιουλία Γουναρίδη/ΑΜ:3238617
/**
 * Κλάση διαχείρισης δανεισμών και επιστροφών βιβλίων
 * Διατηρεί πλήρες ιστορικό μέσω return_date (χωρίς διαγραφή εγγραφών)
 *
 * @package Library_CN5006
 */

class Loan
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
     * Μετατρέπει μια ενεργή κράτηση σε ενεργό δανεισμό (σε μία συναλλαγή)
     *
     * @param int $reservationId Το id της ενεργής κράτησης
     * @param string|null $dueDate Προθεσμία επιστροφής (YYYY-MM-DD), προεπιλογή +14 ημέρες
     * @return array ['success' => bool, 'message' => string]
     */
    public function createFromReservation($reservationId, $dueDate = null)
    {
        $reservationId = (int)$reservationId;
        if ($reservationId <= 0) {
            return ['success' => false, 'message' => 'Μη έγκυρος κωδικός κράτησης.'];
        }

        $dueDate = $dueDate ? cleanInput($dueDate) : date('Y-m-d', strtotime('+14 days'));
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dueDate) || $dueDate < date('Y-m-d')) {
            return ['success' => false, 'message' => 'Η ημερομηνία επιστροφής δεν είναι έγκυρη.'];
        }

        try {
            $this->conn->beginTransaction();

            $resStmt = $this->conn->prepare(
                "SELECT id, user_id, book_id
                 FROM reservations
                 WHERE id = ? AND status = 'active'
                 FOR UPDATE"
            );
            $resStmt->execute([$reservationId]);
            $reservation = $resStmt->fetch();

            if (!$reservation) {
                $this->conn->rollBack();
                return ['success' => false, 'message' => 'Η κράτηση δεν βρέθηκε ή δεν είναι πλέον ενεργή.'];
            }

            // Έλεγχος ότι το αντίτυπο δεν έχει ήδη ανοιχτό δανεισμό
            $openLoanStmt = $this->conn->prepare(
                'SELECT id FROM loans WHERE book_id = ? AND return_date IS NULL LIMIT 1'
            );
            $openLoanStmt->execute([(int)$reservation['book_id']]);
            if ($openLoanStmt->fetch()) {
                $this->conn->rollBack();
                return ['success' => false, 'message' => 'Το αντίτυπο είναι ήδη δανεισμένο.'];
            }

            // Ολοκλήρωση κράτησης και καταχώριση δανεισμού
            $updateRes = $this->conn->prepare(
                "UPDATE reservations SET status = 'completed' WHERE id = ?"
            );
            $updateRes->execute([$reservationId]);

            $insertLoan = $this->conn->prepare(
                "INSERT INTO loans (user_id, book_id, reservation_id, due_date, status)
                 VALUES (?, ?, ?, ?, 'active')"
            );
            $insertLoan->execute([
                (int)$reservation['user_id'],
                (int)$reservation['book_id'],
                $reservationId,
                $dueDate,
            ]);

            $this->conn->commit();
            return ['success' => true, 'message' => 'Ο δανεισμός καταχωρήθηκε με επιτυχία!'];
        } catch (PDOException $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            error_log('Loan::createFromReservation error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Παρουσιάστηκε σφάλμα κατά τη μετατροπή της κράτησης σε δανεισμό.'];
        }
    }

    /**
     * Καταχωρεί απευθείας δανεισμό (χωρίς προηγούμενη κράτηση) για διαθέσιμο αντίτυπο
     *
     * @param int $userId Το id του μέλους
     * @param int $bookId Το id του αντιτύπου
     * @param string|null $dueDate Προθεσμία επιστροφής (YYYY-MM-DD), προεπιλογή +14 ημέρες
     * @return array ['success' => bool, 'message' => string]
     */
    public function createDirect($userId, $bookId, $dueDate = null)
    {
        $userId = (int)$userId;
        $bookId = (int)$bookId;

        if ($userId <= 0 || $bookId <= 0) {
            return ['success' => false, 'message' => 'Παρακαλώ επιλέξτε έγκυρο μέλος και αντίτυπο.'];
        }

        $dueDate = $dueDate ? cleanInput($dueDate) : date('Y-m-d', strtotime('+14 days'));
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dueDate) || $dueDate < date('Y-m-d')) {
            return ['success' => false, 'message' => 'Η ημερομηνία επιστροφής πρέπει να είναι σημερινή ή μελλοντική.'];
        }

        try {
            $this->conn->beginTransaction();

            $lockStmt = $this->conn->prepare('SELECT id FROM books WHERE id = ? FOR UPDATE');
            $lockStmt->execute([$bookId]);
            if (!$lockStmt->fetch()) {
                $this->conn->rollBack();
                return ['success' => false, 'message' => 'Το αντίτυπο δεν βρέθηκε.'];
            }

            $availStmt = $this->conn->prepare('SELECT is_available FROM book_availability WHERE id = ? LIMIT 1');
            $availStmt->execute([$bookId]);
            $book = $availStmt->fetch();

            if (!$book || (int)$book['is_available'] !== 1) {
                $this->conn->rollBack();
                return ['success' => false, 'message' => 'Το αντίτυπο δεν είναι διαθέσιμο για άμεσο δανεισμό.'];
            }

            $insertStmt = $this->conn->prepare(
                "INSERT INTO loans (user_id, book_id, reservation_id, due_date, status)
                 VALUES (?, ?, NULL, ?, 'active')"
            );
            $insertStmt->execute([$userId, $bookId, $dueDate]);

            $this->conn->commit();
            return ['success' => true, 'message' => 'Ο άμεσος δανεισμός καταχωρήθηκε με επιτυχία!'];
        } catch (PDOException $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            error_log('Loan::createDirect error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Παρουσιάστηκε σφάλμα κατά την καταχώριση του δανεισμού.'];
        }
    }

    /**
     * Καταχωρεί την επιστροφή ενός δανεισμένου αντιτύπου (συμπληρώνοντας το return_date)
     *
     * @param int $loanId Το id του δανεισμού
     * @return array ['success' => bool, 'message' => string]
     */
    public function markReturned($loanId)
    {
        $loanId = (int)$loanId;
        if ($loanId <= 0) {
            return ['success' => false, 'message' => 'Μη έγκυρος κωδικός δανεισμού.'];
        }

        try {
            $stmt = $this->conn->prepare(
                "UPDATE loans
                 SET return_date = CURDATE(), status = 'returned'
                 WHERE id = ? AND return_date IS NULL"
            );
            $stmt->execute([$loanId]);

            if ($stmt->rowCount() !== 1) {
                return ['success' => false, 'message' => 'Ο δανεισμός δεν βρέθηκε ή έχει ήδη επιστραφεί.'];
            }

            return ['success' => true, 'message' => 'Η επιστροφή του αντιτύπου καταχωρήθηκε με επιτυχία.'];
        } catch (PDOException $e) {
            error_log('Loan::markReturned error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Παρουσιάστηκε σφάλμα κατά την καταχώριση της επιστροφής.'];
        }
    }

    /**
     * Επιστρέφει το ιστορικό δανεισμών ενός συγκεκριμένου μέλους
     *
     * @param int $userId Το id του μέλους
     * @return array Λίστα δανεισμών
     */
    public function getByUser($userId)
    {
        $stmt = $this->conn->prepare(
            "SELECT l.id, l.book_id, l.loan_date, l.due_date, l.return_date,
                    CASE
                        WHEN l.return_date IS NOT NULL THEN 'returned'
                        WHEN l.due_date < CURDATE() THEN 'overdue'
                        ELSE 'active'
                    END AS status,
                    b.title, b.author, b.isbn
             FROM loans l
             INNER JOIN books b ON b.id = l.book_id
             WHERE l.user_id = ?
             ORDER BY l.loan_date DESC, l.id DESC"
        );
        $stmt->execute([(int)$userId]);
        return $stmt->fetchAll();
    }

    /**
     * Επιστρέφει όλους τους δανεισμούς όλων των μελών (για τον βιβλιοθηκονόμο)
     *
     * @param string $statusFilter Προαιρετικό φίλτρο (active, returned, overdue)
     * @return array Λίστα δανεισμών
     */
    public function getAll($statusFilter = '')
    {
        $statusFilter = cleanInput($statusFilter);

        $sql = "SELECT l.id, l.user_id, l.book_id, l.reservation_id, l.loan_date, l.due_date, l.return_date,
                       CASE
                           WHEN l.return_date IS NOT NULL THEN 'returned'
                           WHEN l.due_date < CURDATE() THEN 'overdue'
                           ELSE 'active'
                       END AS status,
                       u.username, u.email,
                       b.title, b.author, b.isbn
                FROM loans l
                INNER JOIN users u ON u.id = l.user_id
                INNER JOIN books b ON b.id = l.book_id";

        if ($statusFilter === 'active') {
            $sql .= ' WHERE l.return_date IS NULL AND l.due_date >= CURDATE()';
        } elseif ($statusFilter === 'overdue') {
            $sql .= ' WHERE l.return_date IS NULL AND l.due_date < CURDATE()';
        } elseif ($statusFilter === 'returned') {
            $sql .= ' WHERE l.return_date IS NOT NULL';
        }

        $sql .= ' ORDER BY l.loan_date DESC, l.id DESC';

        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll();
    }
}