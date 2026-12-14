<?php
// Εργασία CN5006 Μαρία Ιουλία Γουναρίδη/ΑΜ:3238617
/**
 * Κοινή κεφαλίδα (Header) και μπάρα πλοήγησης για όλες τις σελίδες
 *
 * @package Library_CN5006
 */

require_once __DIR__ . '/bootstrap.php';

$currentPage = basename($_SERVER['PHP_SELF']);
$isLoggedIn = !empty($_SESSION['user_id']);
$roleId = isset($_SESSION['role_id']) ? (int)$_SESSION['role_id'] : 0;
$username = $_SESSION['username'] ?? '';
$roleMenu = ($isLoggedIn && isset(ROLE_MENUS[$roleId])) ? ROLE_MENUS[$roleId] : [];
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(($pageTitle ?? 'Αρχική') . ' - ' . APP_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <?php if (!empty($loadLeaflet)): ?>
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
              integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
              crossorigin="">
    <?php endif; ?>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="d-flex flex-column min-vh-100">
<header>
    <nav class="navbar navbar-expand-lg navbar-dark lib-navbar">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="<?= $isLoggedIn ? 'dashboard.php' : 'index.php' ?>">
                <img src="pictures/logo.png" alt="Λογότυπο Δημοτικής Βιβλιοθήκης" class="navbar-logo">
                <span><?= e(APP_NAME) ?></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
                    aria-controls="mainNavbar" aria-expanded="false" aria-label="Εναλλαγή πλοήγησης">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                    <?php if ($isLoggedIn): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= $currentPage === 'dashboard.php' ? 'active fw-semibold' : '' ?>"
                               href="dashboard.php" <?= $currentPage === 'dashboard.php' ? 'aria-current="page"' : '' ?>>
                                Dashboard
                            </a>
                        </li>
                        <?php foreach ($roleMenu as $file => $label): ?>
                            <li class="nav-item">
                                <a class="nav-link <?= $currentPage === $file ? 'active fw-semibold' : '' ?>"
                                   href="<?= e($file) ?>" <?= $currentPage === $file ? 'aria-current="page"' : '' ?>>
                                    <?= e($label) ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                        <li class="nav-item">
                            <span class="nav-link">Χρήστης: <?= e($username) ?></span>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="logout.php">Αποσύνδεση</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link <?= $currentPage === 'index.php' ? 'active fw-semibold' : '' ?>"
                               href="index.php" <?= $currentPage === 'index.php' ? 'aria-current="page"' : '' ?>>
                                Αρχική
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $currentPage === 'login.php' ? 'active fw-semibold' : '' ?>"
                               href="login.php" <?= $currentPage === 'login.php' ? 'aria-current="page"' : '' ?>>
                                Σύνδεση
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $currentPage === 'register.php' ? 'active fw-semibold' : '' ?>"
                               href="register.php" <?= $currentPage === 'register.php' ? 'aria-current="page"' : '' ?>>
                                Εγγραφή
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
</header>
<main class="container my-4 flex-grow-1">