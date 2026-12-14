<?php
// Εργασία CN5006 Μαρία Ιουλία Γουναρίδη/ΑΜ:3238617
/**
 * Κλάση διαχείρισης κρατήσεων βιβλίων
 * Ελέγχει τη διαθεσιμότητα μέσω της όψης book_availability και προστατεύει την ιδιοκτησία κράτησης
 *
 * @package Library_CN5006
 */

class Reservation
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
     * Δημιουργεί νέα ενεργή κράτηση αν το αντίτυπο είναι διαθέσιμο
     *
     * @param int $userId Το id του μέλους (από το $_SESSION)
     * @param int $bookId Το id του αντιτύπου
     * @return array ['success' => bool, 'message' => string]
     */
    public function create($userId, $bookId)
    {
        $userId = (int)$userId;
        $bookId = (int)$bookId;

        if ($userId <= 0 || $bookId <= 0) {
            return ['success' => false, 'message' => 'Μη έγκυρα στοιχεία κράτησης.'];
        }

        try {
            $this->conn->beginTransaction();

            // Κλείδωμα της γραμμής του αντιτύπου για αποφυγή ταυτόχρονης διπλής κράτησης
            $lockStmt = $this->conn->prepare('SELECT id FROM books WHERE id = ? FOR UPDATE');
            $lockStmt->execute([$bookId]);
            if (!$lockStmt->fetch()) {
                $this->conn->rollBack();
                return ['success' => false, 'message' => 'Το επιλεγμένο αντίτυπο δεν βρέθηκε.'];
            }

            // Δυναμικός έλεγχος διαθεσιμότητας από την όψη book_availability
            $availStmt = $this->conn->prepare('SELECT is_available FROM book_availability WHERE id = ? LIMIT 1');
            $availStmt->execute([$bookId]);
            $book = $availStmt->fetch();

            if (!$book || (int)$book['is_available'] !== 1) {
                $this->conn->rollBack();
                return ['success' => false, 'message' => 'Το συγκεκριμένο αντίτυπο δεν είναι πλέον διαθέσιμο για κράτηση.'];
            }

            $insertStmt = $this->conn->prepare(
                "INSERT INTO reservations (user_id, book_id, status) VALUES (?, ?, 'active')"
            );
            $insertStmt->execute([$userId, $bookId]);

            $this->conn->commit();
            return ['success' => true, 'message' => 'Η κράτηση του αντιτύπου ολοκληρώθηκε με επιτυχία!'];
        } catch (PDOException $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            error_log('Reservation::create error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Παρουσιάστηκε σφάλμα κατά την καταχώριση της κράτησης.'];
        }
    }

    /**
     * Ακυρώνει μια ενεργή κράτηση (με αλλαγή status σε cancelled, χωρίς διαγραφή ιστορικού)
     * Για μέλη ελέγχει αυστηρά ότι η κράτηση ανήκει στον συνδεδεμένο χρήστη
     *
     * @param int $reservationId Το id της κράτησης
     * @param int $userId Το id του συνδεδεμένου χρήστη από το $_SESSION
     * @param bool $isLibrarian True αν την ακύρωση κάνει βιβλιοθηκονόμος
     * @return array ['success' => bool, 'message' => string]
     */
    public function cancel($reservationId, $userId, $isLibrarian = false)
    {
        $reservationId = (int)$reservationId;
        $userId = (int)$userId;

        if ($reservationId <= 0) {
            return ['success' => false, 'message' => 'Μη έγκυρος κωδικός κράτησης.'];
        }

        try {
            if ($isLibrarian) {
                $stmt = $this->conn->prepare(
                    "UPDATE reservations
                     SET status = 'cancelled'
                     WHERE id = ? AND status = 'active'"
                );
                $stmt->execute([$reservationId]);
            } else {
                // Το user_id έρχεται πάντα από το session, όχι από τη φόρμα
                $stmt = $this->conn->prepare(
                    "UPDATE reservations
                     SET status = 'cancelled'
                     WHERE id = ? AND user_id = ? AND status = 'active'"
                );
                $stmt->execute([$reservationId, $userId]);
            }

            if ($stmt->rowCount() !== 1) {
                return ['success' => false, 'message' => 'Η ενεργή κράτηση δεν βρέθηκε ή δεν έχετε δικαίωμα ακύρωσης.'];
            }

            return ['success' => true, 'message' => 'Η κράτηση ακυρώθηκε με επιτυχία.'];
        } catch (PDOException $e) {
            error_log('Reservation::cancel error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Παρουσιάστηκε σφάλμα κατά την ακύρωση της κράτησης.'];
        }
    }

    /**
     * Επιστρέφει το ιστορικό κρατήσεων ενός συγκεκριμένου μέλους
     *
     * @param int $userId Το id του μέλους
     * @return array Λίστα κρατήσεων
     */
    public function getByUser($userId)
    {
        $stmt = $this->conn->prepare(
            'SELECT r.id, r.book_id, r.reserved_at, r.status,
                    b.title, b.author, b.isbn
             FROM reservations r
             INNER JOIN books b ON b.id = r.book_id
             WHERE r.user_id = ?
             ORDER BY r.reserved_at DESC, r.id DESC'
        );
        $stmt->execute([(int)$userId]);
        return $stmt->fetchAll();
    }

    /**
     * Επιστρέφει όλες τις κρατήσεις όλων των μελών (για τον βιβλιοθηκονόμο)
     *
     * @param string $statusFilter Προαιρετικό φίλτρο κατάστασης (active, completed, cancelled)
     * @return array Λίστα κρατήσεων
     */
    public function getAll($statusFilter = '')
    {
        $statusFilter = cleanInput($statusFilter);
        $allowed = ['active', 'completed', 'cancelled'];

        $sql = 'SELECT r.id, r.user_id, r.book_id, r.reserved_at, r.status,
                       u.username, u.email,
                       b.title, b.author, b.isbn
                FROM reservations r
                INNER JOIN users u ON u.id = r.user_id
                INNER JOIN books b ON b.id = r.book_id';
        $params = [];

        if (in_array($statusFilter, $allowed, true)) {
            $sql .= ' WHERE r.status = ?';
            $params[] = $statusFilter;
        }

        $sql .= ' ORDER BY r.reserved_at DESC, r.id DESC';

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}