<?php
// Εργασία CN5006 Μαρία Ιουλία Γουναρίδη/ΑΜ:3238617
/**
 * Αρχείο ρυθμίσεων της εφαρμογής-Configuration
 * 
 * Ορίζει τις σταθερές σύνδεσης με τη βάση δεδομένων MariaDB/MySQL, 
 * τους ειδικούς κωδικούς εγγραφής της βιβλιοθήκης και τους ρόλους RBAC 
 * και τις παραμέτρους του χάρτη
 * 
 * @package Library_CN5006
 */

// 1.Στοιχεία σύνδεσης Βάσης Δεδομένων
//  Χρησιμοποιώ '127.0.0.1' (TCP/IP) για πλήρη συμβατότητα σε macOS και Windows XAMPP
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'library_database');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// 2.Ειδικοί κωδικοί ασφάλειας στην εγγραφή (όπως ορίζεται στην εκφώνηση)
define('REG_CODE_MEMBER', 'MEMB2026');
define('REG_CODE_LIBRARIAN', 'LIBR2026');

// 3.Αναγνωριστικά Ρόλων που αντιστοιχούν στο πεδίο `id` του πίνακα `roles`
define('ROLE_MEMBER', 1);
define('ROLE_LIBRARIAN', 2);

//  4.Στοιχεία εφαρμογής και ρυθμίσεις χάρτη
define('APP_NAME', 'Δημοτική Βιβλιοθήκη');
define('LIBRARY_LAT', 38.2466);
define('LIBRARY_LNG', 21.7346);
define('LIBRARY_ZOOM', 17);
define('LIBRARY_POPUP', '<strong>Δημοτική Βιβλιοθήκη</strong><br>Δευτέρα - Παρασκευή: 09:00 - 20:00');

// 5. Επιλογές πλοήγησης ανά ρόλο (RBAC)
define('ROLE_MENUS', [
    ROLE_MEMBER => [
        'books.php' => 'Κατάλογος Βιβλίων',
        'my_reservations.php' => 'Οι Κρατήσεις μου',
        'my_loans.php' => 'Οι Δανεισμοί μου',
    ],
    ROLE_LIBRARIAN => [
        'manage_books.php' => 'Διαχείριση Βιβλίων',
        'manage_reservations.php' => 'Κρατήσεις Μελών',
        'manage_loans.php' => 'Δανεισμοί & Επιστροφές',
    ],
]);
