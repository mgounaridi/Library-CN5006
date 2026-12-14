<?php
// Εργασία CN5006 Μαρία Ιουλία Γουναρίδη/ΑΜ:3238617
/**
 * Αποσύνδεση χρήστη και καταστροφή του PHP session
 *
 * @package Library_CN5006
 */

require_once __DIR__ . '/includes/bootstrap.php';

$auth->logout();
redirect('index.php');