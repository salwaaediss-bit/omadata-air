<?php
// sidebar.php - Komponen sidebar untuk admin
?>
<!-- Sidebar -->
<div class="col-md-2 sidebar p-0">
    <div class="p-3 text-center border-bottom">
        <h5 class="mb-0">
            <i class="fas fa-plane me-2"></i>Omadata Air
        </h5>
        <small class="text-muted">Admin Panel</small>
    </div>
    
    <nav class="nav flex-column mt-3">
        <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>" href="dashboard.php">
            <i class="fas fa-tachometer-alt me-2"></i>Dashboard
        </a>
        <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'manage_flights.php' ? 'active' : '' ?>" href="manage_flights.php">
            <i class="fas fa-plane me-2"></i>Penerbangan
        </a>
        <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'manage_bookings.php' ? 'active' : '' ?>" href="manage_bookings.php">
            <i class="fas fa-ticket-alt me-2"></i>Pemesanan
        </a>
        <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'manage_users.php' ? 'active' : '' ?>" href="manage_users.php">
            <i class="fas fa-users me-2"></i>Users
        </a>
        <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'manage_payments.php' ? 'active' : '' ?>" href="manage_payments.php">
            <i class="fas fa-credit-card me-2"></i>Pembayaran
        </a>
        <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'manage_promo.php' ? 'active' : '' ?>" href="manage_promo.php">
            <i class="fas fa-percentage me-2"></i>Promo
        </a>
        <a class="nav-link" href="../home.php" target="_blank">
            <i class="fas fa-external-link-alt me-2"></i>Lihat Website
        </a>
        <a class="nav-link text-danger" href="logout.php">
            <i class="fas fa-sign-out-alt me-2"></i>Logout
        </a>
    </nav>
</div>