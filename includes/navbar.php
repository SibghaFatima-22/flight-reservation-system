<?php
$base = '/flight_reservation';
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar navbar-expand-lg skywave-navbar">
    <div class="container">
        <!-- Brand -->
        <a class="navbar-brand skywave-brand" href="<?= $base ?>/index.php">
            <i class="bi bi-airplane-fill"></i>
            <span>SkyWave</span>
        </a>

        <!-- Toggler -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-1">

                <?php if (!isLoggedIn()): ?>
                    <!-- Public nav -->
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base ?>/index.php">
                            <i class="bi bi-house"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base ?>/passenger/search_flights.php">
                            <i class="bi bi-search"></i> Flights
                        </a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-outline-light btn-sm px-3" href="<?= $base ?>/auth/login.php">
                            <i class="bi bi-box-arrow-in-right"></i> Login
                        </a>
                    </li>
                    <li class="nav-item ms-1">
                        <a class="btn btn-accent btn-sm px-3" href="<?= $base ?>/auth/register.php">
                            <i class="bi bi-person-plus"></i> Register
                        </a>
                    </li>

                <?php elseif ($_SESSION['role'] === 'admin'): ?>
                    <!-- Admin nav -->
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base ?>/admin/dashboard.php">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base ?>/admin/flights.php">
                            <i class="bi bi-airplane"></i> Flights
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base ?>/admin/bookings.php">
                            <i class="bi bi-journal-bookmark"></i> Bookings
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base ?>/admin/users.php">
                            <i class="bi bi-people"></i> Users
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base ?>/admin/payments.php">
                            <i class="bi bi-credit-card"></i> Payments
                        </a>
                    </li>

                <?php elseif ($_SESSION['role'] === 'staff'): ?>
                    <!-- Staff nav -->
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base ?>/staff/dashboard.php">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base ?>/staff/bookings.php">
                            <i class="bi bi-journal-bookmark"></i> Bookings
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base ?>/staff/checkin.php">
                            <i class="bi bi-person-check"></i> Check-In
                        </a>
                    </li>

                <?php elseif ($_SESSION['role'] === 'passenger'): ?>
                    <!-- Passenger nav -->
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base ?>/passenger/dashboard.php">
                            <i class="bi bi-house"></i> My Portal
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base ?>/passenger/search_flights.php">
                            <i class="bi bi-search"></i> Search Flights
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base ?>/passenger/my_bookings.php">
                            <i class="bi bi-ticket-perforated"></i> My Bookings
                        </a>
                    </li>
                <?php endif; ?>

                <?php if (isLoggedIn()): ?>
                    <!-- Logged in user dropdown -->
                    <li class="nav-item dropdown ms-lg-2">
                        <a class="btn btn-outline-light btn-sm px-3 dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i>
                            <?= htmlspecialchars($_SESSION['name']) ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><span class="dropdown-item-text text-muted small">
                                Signed in as <strong><?= strtoupper($_SESSION['role']) ?></strong>
                            </span></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?= $base ?>/auth/logout.php">
                                <i class="bi bi-box-arrow-right text-danger"></i> Logout
                            </a></li>
                        </ul>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
