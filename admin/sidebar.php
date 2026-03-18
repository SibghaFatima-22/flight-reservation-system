<?php
$currentFile = basename($_SERVER['PHP_SELF']);
$base = '/flight_reservation';
?>
<div class="admin-sidebar">
    <div class="text-center mb-4">
        <div style="font-family:'Bebas Neue',sans-serif;font-size:1.4rem;color:#fff;letter-spacing:.1em;">
            <i class="bi bi-airplane-fill" style="color:#f59e0b"></i> SkyWave
        </div>
        <div style="font-size:.7rem;color:rgba(255,255,255,.35);text-transform:uppercase;letter-spacing:.12em;">Admin Panel</div>
    </div>

    <!-- User info -->
    <div class="d-flex align-items-center gap-2 mb-4 p-2 rounded-3" style="background:rgba(255,255,255,.07)">
        <div style="width:36px;height:36px;border-radius:50%;background:#1e6fff;display:flex;align-items:center;justify-content:center;font-weight:700;color:#fff;font-size:.85rem;flex-shrink:0;">
            <?= strtoupper(substr($_SESSION['name'], 0, 1)) ?>
        </div>
        <div>
            <div style="font-size:.85rem;color:#fff;font-weight:600;"><?= htmlspecialchars($_SESSION['name']) ?></div>
            <div style="font-size:.7rem;color:rgba(255,255,255,.4);">Administrator</div>
        </div>
    </div>

    <div class="sidebar-label">Main</div>
    <a href="<?= $base ?>/admin/dashboard.php"
       class="sidebar-link <?= $currentFile == 'dashboard.php' ? 'active' : '' ?>">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    <div class="sidebar-label">Manage</div>
    <a href="<?= $base ?>/admin/flights.php"
       class="sidebar-link <?= $currentFile == 'flights.php' ? 'active' : '' ?>">
        <i class="bi bi-airplane"></i> Flights
    </a>
    <a href="<?= $base ?>/admin/bookings.php"
       class="sidebar-link <?= $currentFile == 'bookings.php' ? 'active' : '' ?>">
        <i class="bi bi-journal-bookmark"></i> Bookings
    </a>
    <a href="<?= $base ?>/admin/users.php"
       class="sidebar-link <?= $currentFile == 'users.php' ? 'active' : '' ?>">
        <i class="bi bi-people"></i> Users
    </a>
    <a href="<?= $base ?>/admin/payments.php"
       class="sidebar-link <?= $currentFile == 'payments.php' ? 'active' : '' ?>">
        <i class="bi bi-credit-card"></i> Payments
    </a>

    <div class="sidebar-label">System</div>
    <a href="<?= $base ?>/index.php" class="sidebar-link">
        <i class="bi bi-house"></i> View Site
    </a>
    <a href="<?= $base ?>/auth/logout.php" class="sidebar-link" style="color:rgba(239,68,68,.8)">
        <i class="bi bi-box-arrow-right"></i> Logout
    </a>
</div>
