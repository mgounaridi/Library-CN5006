<?php
// Εργασία CN5006 Μαρία Ιουλία Γουναρίδη/ΑΜ:3238617
/**
 * Κλάση διαχείρισης βιβλίων / φυσικών αντιτύπων (CRUD)
 * Διαβάζει τη δυναμική διαθεσιμότητα από την όψη book_availability
 *
 * @package Library_CN5006
 */

class Book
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
     * Επιστρέφει όλα τα αντίτυπα βιβλίων με τη δυναμική τους κατάσταση
     * Υποστηρίζει προαιρετική αναζήτηση και φιλτράρισμα ανά κατηγορία
     *
     * @param string $search Όρος αναζήτησης (τίτλος, συγγραφέας ή ISBN)
     * @param string $category Κατηγορία βιβλίου
     * @return array Λίστα αντιτύπων
     */
    public function getAll($search = '', $category = '')
    {
        $search = cleanInput($search);
        $category = cleanInput($category);

        $sql = 'SELECT id, title, author, isbn, category, published_year, created_at, status, is_available
                FROM book_availability
                WHERE 1=1';
        $params = [];

        if ($search !== '') {
            $sql .= ' AND (title LIKE ? OR author LIKE ? OR isbn LIKE ?)';
            $like = '%' . $search . '%';
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }

        if ($category !== '') {
            $sql .= ' AND category = ?';
            $params[] = $category;
        }

        $sql .= ' ORDER BY id DESC';

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Επιστρέφει ένα συγκεκριμένο αντίτυπο με βάση το μοναδικό id του
     *
     * @param int $id Το id του αντιτύπου
     * @return array|false Τα στοιχεία του αντιτύπου ή false αν δεν βρεθεί
     */
    public function getById($id)
    {
        $stmt = $this->conn->prepare(
            'SELECT id, title, author, isbn, category, published_year, created_at, status, is_available
             FROM book_availability
             WHERE id = ?
             LIMIT 1'
        );
        $stmt->execute([(int)$id]);
        return $stmt->fetch();
    }

    /**
     * Επιστρέφει τις μοναδικές κατηγορίες βιβλίων για το φίλτρο αναζήτησης
     *
     * @return array Λίστα κατηγοριών
     */
    public function getCategories()
    {
        $stmt = $this->conn->query('SELECT DISTINCT category FROM books ORDER BY category ASC');
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    /**
     * Καταχωρεί ένα νέο φυσικό αντίτυπο βιβλίου (επιτρέπονται πολλαπλά αντίτυπα με ίδιο ISBN)
     *
     * @param string $title Τίτλος βιβλίου
     * @param string $author Συγγραφέας
     * @param string $isbn Κωδικός ISBN
     * @param string $category Κατηγορία
     * @param int|string|null $publishedYear Έτος έκδοσης (προαιρετικό)
     * @return array ['success' => bool, 'message' => string]
     */
    public function create($title, $author, $isbn, $category, $publishedYear = null)
    {
        $title = cleanInput($title);
        $author = cleanInput($author);
        $isbn = cleanInput($isbn);
        $category = cleanInput($category);
        $year = ($publishedYear !== null && cleanInput((string)$publishedYear) !== '')
            ? (int)$publishedYear
            : null;

        if ($title === '' || $author === '' || $isbn === '' || $category === '') {
            return ['success' => false, 'message' => 'Παρακαλώ συμπληρώστε τίτλο, συγγραφέα, ISBN και κατηγορία.'];
        }

        if ($year !== null && ($year < 1000 || $year > (int)date('Y') + 1)) {
            return ['success' => false, 'message' => 'Παρακαλώ εισάγετε έγκυρο έτος έκδοσης.'];
        }

        try {
            $stmt = $this->conn->prepare(
                'INSERT INTO books (title, author, isbn, category, published_year)
                 VALUES (?, ?, ?, ?, ?)'
            );
            $stmt->execute([$title, $author, $isbn, $category, $year]);

            return ['success' => true, 'message' => 'Το νέο αντίτυπο καταχωρήθηκε με επιτυχία.'];
        } catch (PDOException $e) {
            error_log('Book::create error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Παρουσιάστηκε σφάλμα κατά την καταχώριση του βιβλίου.'];
        }
    }

    /**
     * Ενημερώνει τα στοιχεία ενός υπάρχοντος αντιτύπου
     *
     * @param int $id Το id του αντιτύπου
     * @param string $title Τίτλος
     * @param string $author Συγγραφέας
     * @param string $isbn ISBN
     * @param string $category Κατηγορία
     * @param int|string|null $publishedYear Έτος έκδοσης
     * @return array ['success' => bool, 'message' => string]
     */
    public function update($id, $title, $author, $isbn, $category, $publishedYear = null)
    {
        $id = (int)$id;
        $title = cleanInput($title);
        $author = cleanInput($author);
        $isbn = cleanInput($isbn);
        $category = cleanInput($category);
        $year = ($publishedYear !== null && cleanInput((string)$publishedYear) !== '')
            ? (int)$publishedYear
            : null;

        if ($id <= 0) {
            return ['success' => false, 'message' => 'Μη έγκυρος κωδικός αντιτύπου.'];
        }

        if ($title === '' || $author === '' || $isbn === '' || $category === '') {
            return ['success' => false, 'message' => 'Παρακαλώ συμπληρώστε όλα τα υποχρεωτικά πεδία.'];
        }

        if ($year !== null && ($year < 1000 || $year > (int)date('Y') + 1)) {
            return ['success' => false, 'message' => 'Παρακαλώ εισάγετε έγκυρο έτος έκδοσης.'];
        }

        // Έλεγχος ύπαρξης πριν το UPDATE (ώστε rowCount() === 0 να σημαίνει «καμία αλλαγή»)
        $existsStmt = $this->conn->prepare('SELECT id FROM books WHERE id = ? LIMIT 1');
        $existsStmt->execute([$id]);
        if (!$existsStmt->fetch()) {
            return ['success' => false, 'message' => 'Το αντίτυπο δεν βρέθηκε.'];
        }

        try {
            $stmt = $this->conn->prepare(
                'UPDATE books
                 SET title = ?, author = ?, isbn = ?, category = ?, published_year = ?
                 WHERE id = ?'
            );
            $stmt->execute([$title, $author, $isbn, $category, $year, $id]);

            if ($stmt->rowCount() === 0) {
                return ['success' => true, 'message' => 'Δεν έγινε κάποια αλλαγή στα στοιχεία του αντιτύπου.'];
            }

            return ['success' => true, 'message' => 'Τα στοιχεία του αντιτύπου ενημερώθηκαν με επιτυχία.'];
        } catch (PDOException $e) {
            error_log('Book::update error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Παρουσιάστηκε σφάλμα κατά την ενημέρωση του αντιτύπου.'];
        }
    }

    /**
     * Διαγράφει ένα αντίτυπο μόνο αν δεν έχει ιστορικό κρατήσεων ή δανεισμών (FK 1451)
     *
     * @param int $id Το id του αντιτύπου
     * @return array ['success' => bool, 'message' => string]
     */
    public function delete($id)
    {
        $id = (int)$id;
        if ($id <= 0) {
            return ['success' => false, 'message' => 'Μη έγκυρος κωδικός αντιτύπου.'];
        }

        try {
            $stmt = $this->conn->prepare('DELETE FROM books WHERE id = ?');
            $stmt->execute([$id]);

            if ($stmt->rowCount() === 0) {
                return ['success' => false, 'message' => 'Το αντίτυπο δεν βρέθηκε.'];
            }

            return ['success' => true, 'message' => 'Το αντίτυπο διαγράφηκε με επιτυχία.'];
        } catch (PDOException $e) {
            // 1451 = foreign key constraint fails (υπάρχουν κρατήσεις ή δανεισμοί)
            if ((int)($e->errorInfo[1] ?? 0) === 1451) {
                return ['success' => false, 'message' => 'Δεν διαγράφεται: υπάρχει ιστορικό κρατήσεων ή δανεισμών για αυτό το αντίτυπο.'];
            }
            error_log('Book::delete error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Παρουσιάστηκε σφάλμα κατά τη διαγραφή του αντιτύπου.'];
        }
    }
}