<?php
// Εργασία CN5006 Μαρία Ιουλία Γουναρίδη/ΑΜ:3238617
/**
 * Βοηθητικές επαναχρησιμοποιούμενες συναρτήσεις ασφαλείας και διεπαφής
 *
 * @package Library_CN5006
 */

/**
 * Εκκινεί το PHP session με ασφαλείς ρυθμίσεις cookie, αν δεν είναι ήδη ενεργό
 *
 * @return void
 */
function startSession()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params([
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }
}

/**
 * Κωδικοποιεί συμβολοσειρά για ασφαλή εμφάνιση σε HTML (προστασία από XSS)
 *
 * @param string|int|null $value Το κείμενο προς εμφάνιση
 * @return string Το ασφαλές κείμενο για HTML
 */
function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

/**
 * Καθαρίζει την είσοδο φόρμας από περιττά κενά στην αρχή και στο τέλος
 *
 * @param string $data Η αρχική είσοδος του χρήστη
 * @return string Η καθαρισμένη συμβολοσειρά
 */
function cleanInput($data)
{
    return trim((string)$data);
}

/**
 * Ανακατευθύνει τον χρήστη σε άλλη σελίδα και τερματίζει άμεσα την εκτέλεση
 *
 * @param string $url Η διεύθυνση προορισμού
 * @return void
 */
function redirect($url)
{
    header('Location: ' . $url);
    exit;
}

/**
 * Δημιουργεί και επιστρέφει το CSRF token του ενεργού session
 *
 * @return string Το 64-ψήφιο δεκαεξαδικό CSRF token
 */
function csrfToken()
{
    startSession();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Επαληθεύει αν το CSRF token της φόρμας ταιριάζει με αυτό του session
 *
 * @param string|null $token Το token που στάλθηκε με POST
 * @return bool True αν είναι έγκυρο, αλλιώς false
 */
function verifyCsrfToken($token)
{
    startSession();
    if (empty($_SESSION['csrf_token']) || !is_string($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Επιστρέφει χρωματιστή ετικέτα (badge) για την κατάσταση ενός βιβλίου
 *
 * @param string $status Η κατάσταση από την όψη book_availability
 * @return string HTML κώδικας badge
 */
function getBookStatusBadge($status)
{
    switch ($status) {
        case 'available':
            return '<span class="badge bg-success">Διαθέσιμο</span>';
        case 'reserved':
            return '<span class="badge bg-warning text-dark">Σε Κράτηση</span>';
        case 'loaned':
            return '<span class="badge bg-danger">Δανεισμένο</span>';
        default:
            return '<span class="badge bg-secondary">Άγνωστο</span>';
    }
}

/**
 * Επιστρέφει χρωματιστή ετικέτα (badge) για την κατάσταση μιας κράτησης
 *
 * @param string $status Η κατάσταση από τη βάση (active, completed, cancelled)
 * @return string HTML κώδικας badge
 */
function getReservationStatusBadge($status)
{
    switch ($status) {
        case 'active':
            return '<span class="badge bg-warning text-dark">Ενεργή</span>';
        case 'completed':
            return '<span class="badge bg-success">Ολοκληρώθηκε</span>';
        case 'cancelled':
            return '<span class="badge bg-secondary">Ακυρώθηκε</span>';
        default:
            return '<span class="badge bg-secondary">Άγνωστο</span>';
    }
}

/**
 * Επιστρέφει χρωματιστή ετικέτα (badge) για την κατάσταση ενός δανεισμού
 *
 * @param string $status Η κατάσταση από τη βάση (active, returned, overdue)
 * @return string HTML κώδικας badge
 */
function getLoanStatusBadge($status)
{
    switch ($status) {
        case 'active':
            return '<span class="badge bg-primary">Ενεργός</span>';
        case 'returned':
            return '<span class="badge bg-success">Επιστράφηκε</span>';
        case 'overdue':
            return '<span class="badge bg-danger">Εκπρόθεσμος</span>';
        default:
            return '<span class="badge bg-secondary">Άγνωστο</span>';
    }
}