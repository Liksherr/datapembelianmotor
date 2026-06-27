<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/functions.php';
cekLogin();

$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sistem Data Pembelian Motor - <?= $pageTitle ?? 'Dashboard' ?>">
    <title><?= $pageTitle ?? 'Dashboard' ?> - Data Pembelian Motor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Sidebar Overlay (Mobile) -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>
    
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="brand-icon">🏍️</div>
            <div class="brand-text">
                Motor Purchase
                <span>Management System</span>
            </div>
        </div>
        
        <nav class="sidebar-nav">
            <div class="nav-section-title">Menu Utama</div>
            <a href="dashboard.php" class="nav-link <?= $currentPage === 'dashboard' ? 'active' : '' ?>" id="nav-dashboard">
                <i class="fas fa-chart-pie"></i> Dashboard
            </a>
            <a href="data.php" class="nav-link <?= $currentPage === 'data' ? 'active' : '' ?>" id="nav-data">
                <i class="fas fa-motorcycle"></i> Data Motor
            </a>
            
            <div class="nav-section-title">Kelola Data</div>
            <a href="tambah.php" class="nav-link <?= $currentPage === 'tambah' ? 'active' : '' ?>" id="nav-tambah">
                <i class="fas fa-plus-circle"></i> Tambah Data
            </a>
            <a href="report_pdf.php" class="nav-link <?= $currentPage === 'report_pdf' ? 'active' : '' ?>" id="nav-report" target="_blank">
                <i class="fas fa-file-pdf"></i> Cetak Report PDF
            </a>
            
            <div class="nav-section-title">Akun</div>
            <a href="logout.php" class="nav-link" id="nav-logout" onclick="return confirm('Yakin ingin logout?')">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </nav>
        
        <div class="sidebar-footer">
            <div class="user-info">
                <div class="user-avatar">
                    <?= strtoupper(substr($_SESSION['nama_lengkap'] ?? 'A', 0, 1)) ?>
                </div>
                <div>
                    <div class="user-name"><?= htmlspecialchars($_SESSION['nama_lengkap'] ?? 'Admin') ?></div>
                    <div class="user-role">Administrator</div>
                </div>
            </div>
        </div>
    </aside>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navbar -->
        <div class="top-navbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn-toggle-sidebar" id="toggleSidebar" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="page-title">
                    <i class="<?= $pageIcon ?? 'fas fa-home' ?>"></i> <?= $pageTitle ?? 'Dashboard' ?>
                </div>
            </div>
            <div class="navbar-actions">
                <span style="font-size: 0.8rem; color: #64748b;">
                    <i class="fas fa-calendar me-1"></i><?= date('d M Y') ?>
                </span>
            </div>
        </div>
        
        <!-- Content Area -->
        <div class="content-area">
            <?php
            $flash = getFlash();
            if ($flash):
            ?>
                <div class="alert alert-custom alert-<?= $flash['type'] ?> alert-dismissible fade show mb-4" role="alert">
                    <i class="fas fa-<?= $flash['type'] === 'success' ? 'check-circle' : ($flash['type'] === 'danger' ? 'exclamation-circle' : 'info-circle') ?> me-2"></i>
                    <?= htmlspecialchars($flash['message']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" style="filter: invert(0.7);"></button>
                </div>
            <?php endif; ?>
