<?php
require_once __DIR__ . '/helpers.php';
$pageTitle = $pageTitle ?? 'Real Estate Property Portal';
$current   = basename($_SERVER['PHP_SELF']);
$flash     = get_flash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | Real Estate Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100 bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= is_logged_in() ? 'dashboard.php' : 'login.php' ?>">
            <i class="bi bi-buildings-fill text-warning me-1"></i> Real Estate Portal
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <?php if (is_logged_in()): ?>
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link<?= nav_active('dashboard.php', $current) ?>" href="dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link<?= nav_active('add_property.php', $current) ?>" href="add_property.php">Add Property</a></li>
                    <li class="nav-item"><a class="nav-link<?= nav_active('manage_properties.php', $current) ?>" href="manage_properties.php">Manage Properties</a></li>
                    <li class="nav-item"><a class="nav-link<?= nav_active('user_management.php', $current) ?>" href="user_management.php">User Management</a></li>
                    <li class="nav-item"><a class="nav-link<?= nav_active('ui_components.php', $current) ?>" href="ui_components.php">UI Components</a></li>
                </ul>
                <span class="navbar-text me-3 text-light">
                    <i class="bi bi-person-circle"></i> <?= e($_SESSION['user_name'] ?? '') ?>
                </span>
                <a class="btn btn-outline-warning btn-sm" href="logout.php">Logout</a>
            <?php else: ?>
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link<?= nav_active('login.php', $current) ?>" href="login.php">Login</a></li>
                    <li class="nav-item"><a class="nav-link<?= nav_active('register.php', $current) ?>" href="register.php">Register</a></li>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</nav>

<main class="container py-4 flex-grow-1">
<?php if ($flash): ?>
    <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show" role="alert">
        <?= e($flash['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>
