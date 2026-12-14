<?php
// Εργασία CN5006 Μαρία Ιουλία Γουναρίδη/ΑΜ:3238617
/**
 * Κεντρικό αρχείο αρχικοποίησης (Bootstrap) της εφαρμογής
 * Φορτώνει ρυθμίσεις, βοηθητικές συναρτήσεις, κλάσεις, session και σύνδεση PDO
 *
 * @package Library_CN5006
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/helpers.php';

// Εκκίνηση ασφαλούς PHP session
startSession();

// Φόρτωση των κλάσεων της εφαρμογής
require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/Auth.php';
require_once __DIR__ . '/../classes/Book.php';
require_once __DIR__ . '/../classes/Reservation.php';
require_once __DIR__ . '/../classes/Loan.php';

// Δημιουργία κοινής σύνδεσης με τη βάση και αντικειμένου Auth
$db = new Database();
$conn = $db->getConnection();
$auth = new Auth($conn);