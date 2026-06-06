<?php
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Admin Panel' ?> — ShopEase Admin</title>
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="layout">
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="brand-icon"><i class="fas fa-shopping-bag"></i></div>
            <div class="brand-text">
                <span class="brand-name">ShopEase</span>
                <span class="brand-sub">Admin Panel</span>
            </div>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-section-label">MAIN</div>
            <a href="dashboard.php" class="nav-item <?= $currentPage === 'dashboard' ? 'active' : '' ?>">
                <i class="fas fa-chart-pie"></i>
                <span>Dashboard</span>
            </a>

            <div class="nav-section-label">CATALOG</div>
            <a href="products.php" class="nav-item <?= $currentPage === 'products' ? 'active' : '' ?>">
                <i class="fas fa-box"></i>
                <span>Products</span>
            </a>
            <a href="categories.php" class="nav-item <?= $currentPage === 'categories' ? 'active' : '' ?>">
                <i class="fas fa-tags"></i>
                <span>Categories</span>
            </a>

            <div class="nav-section-label">SALES</div>
            <a href="orders.php" class="nav-item <?= $currentPage === 'orders' ? 'active' : '' ?>">
                <i class="fas fa-receipt"></i>
                <span>Orders</span>
            </a>

            <div class="nav-section-label">USERS</div>
            <a href="users.php" class="nav-item <?= $currentPage === 'users' ? 'active' : '' ?>">
                <i class="fas fa-users"></i>
                <span>Customers</span>
            </a>

            <div class="nav-section-label">ACCOUNT</div>
            <a href="settings.php" class="nav-item <?= $currentPage === 'settings' ? 'active' : '' ?>">
                <i class="fas fa-cog"></i>
                <span>Settings</span>
            </a>
            <a href="logout.php" class="nav-item nav-logout">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </nav>
    </aside>

    <!-- Main content -->
    <div class="main-wrap">
        <!-- Top navbar -->
        <header class="topbar">
            <button class="sidebar-toggle" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>
            <div class="topbar-title"><?= $pageTitle ?? '' ?></div>
            <div class="topbar-right">
                <div class="admin-badge">
                    <div class="admin-avatar"><?= strtoupper(substr(adminName(), 0, 1)) ?></div>
                    <span><?= htmlspecialchars(adminName()) ?></span>
                </div>
            </div>
        </header>

        <!-- Page content starts here -->
        <main class="content">