<?php
require_once '../config/db.php';
requireRole('passenger');
$pageTitle = 'My Dashboard';
$uid = $_SESSION['user_id'];

$totalBookings   = $conn->query("SELECT COUNT(*) as c FROM bookings WHERE user_id=$uid")->fetch_assoc()['c'];
$activeBookings  = $conn->query("SELECT COUNT(*) as c FROM bookings WHERE user_id=$uid AND status IN ('confirmed','pending','checked_in')")->fetch_assoc()['c'];
$totalSpent      = $conn->query("SELECT COALESCE(SUM(p.amount),0) as c FROM payments p JOIN bookings b ON p.booking_id=b.id WHERE b.user_id=$uid AND p.status='completed'")->fetch_assoc()['c'];

$upcomingFlights = $conn->query("
    SELECT b.*, f.flight_number, f.origin, f.origin_code,
           f.destination, f.dest_code, f.departure_time, f.arrival_time, f.aircraft
    FROM bookings b
    JOIN flights f ON b.flight_id=f.id
    WHERE b.user_id=$uid AND b.status IN ('confirmed','pending','checked_in')
    AND f.departure_time > NOW()
    ORDER BY f.departure_time ASC LIMIT 3
")->fetch_all(MYSQLI_ASSOC);

$recentBookings = $conn->query("
    SELECT b.*, f.flight_number, f.origin, f.destination, f.departure_time
    FROM bookings b JOIN flights f ON b.flight_id=f.id
    WHERE b.user_id=$uid ORDER BY b.booked_at DESC LIMIT 5
")->fetch_all(MYSQLI_ASSOC);

include '_head.php';
?>

<div class="pg-header">
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem">
        <div>
            <h1>Welcome Back, <?= htmlspecialchars(explode(' ',$_SESSION['name'])[0]) ?>! ✈️</h1>
            <p>Here's your travel overview — <?= date('l, d F Y') ?></p>
        </div>
        <a href="search_flights.php" class="btn-sky" style="background:#f59e0b;color:#0a1628">
            <i class="bi bi-search"></i> Search Flights
        </a>
    </div>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-4">
        <div class="stat-mini">
            <div class="val"><?= $totalBookings ?></div>
            <div class="lbl">Total Bookings</div>
        </div>
    </div>
    <div class="col-4">
        <div class="stat-mini">
            <div class="val" style="color:#1e6fff"><?= $activeBookings ?></div>
            <div class="lbl">Active Trips</div>
        </div>
    </div>
    <div class="col-4">
        <div class="stat-mini">
            <div class="val" style="color:#10b981">$<?= number_format($totalSpent,0) ?></div>
            <div class="lbl">Total Spent</div>
        </div>
    </div>
</div>

<!-- Upcoming Flights -->
<?php if (!empty($upcomingFlights)): ?>
<div class="card2 mb-4">
    <div class="card2-head">
        <h5><i class="bi bi-airplane-fill me-2"></i>Your Upcoming Flights</h5>
        <a href="my_bookings.php" style="color:rgba(255,255,255,.6);font-size:.8rem;text-decoration:none">View all →</a>
    </div>
    <div class="card2-body">
        <?php foreach($upcomingFlights as $b): ?>
        <div style="border:1.5px solid #e2e8f0;border-radius:12px;padding:1.1rem 1.25rem;margin-bottom:.75rem;transition:all .2s"
             onmouseover="this.style.borderColor='#1e6fff'" onmouseout="this.style.borderColor='#e2e8f0'">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:.75rem">
                <div>
                    <div style="font-size:.72rem;color:#94a3b8;font-weight:700;letter-spacing:.08em;text-transform:uppercase;margin-bottom:4px">
                        <?= htmlspecialchars($b['flight_number']) ?> &nbsp;·&nbsp; <?= ucfirst($b['class']) ?> Class
                    </div>
                    <div class="route-big">
                        <?= htmlspecialchars($b['origin_code']) ?>
                        <span class="route-arrow"><i class="bi bi-arrow-right"></i></span>
                        <?= htmlspecialchars($b['dest_code']) ?>
                    </div>
                    <div style="font-size:.8rem;color:#64748b;margin-top:2px">
                        <?= htmlspecialchars($b['origin']) ?> → <?= htmlspecialchars($b['destination']) ?>
                    </div>
                </div>
                <div style="text-align:right">
                    <span class="badge2 b-<?= $b['status'] ?>"><?= $b['status'] ?></span>
                    <div style="font-size:.82rem;color:#64748b;margin-top:.5rem">
                        <i class="bi bi-calendar3 me-1"></i><?= date('d M Y', strtotime($b['departure_time'])) ?>
                    </div>
                    <div style="font-size:.82rem;color:#64748b">
                        <i class="bi bi-clock me-1"></i><?= date('H:i', strtotime($b['departure_time'])) ?> → <?= date('H:i', strtotime($b['arrival_time'])) ?>
                    </div>
                    <div style="font-size:.8rem;color:#94a3b8;margin-top:2px">
                        <i class="bi bi-airplane me-1"></i><?= htmlspecialchars($b['aircraft']) ?>
                    </div>
                </div>
            </div>
            <div style="display:flex;gap:.5rem;margin-top:.85rem;padding-top:.75rem;border-top:1px solid #f1f5f9">
                <code style="background:#f1f5f9;padding:3px 8px;border-radius:6px;font-size:.75rem"><?= $b['booking_ref'] ?></code>
                <span style="font-size:.8rem;color:#64748b"><i class="bi bi-people me-1"></i><?= $b['passengers'] ?> passenger(s)</span>
                <span style="font-size:.8rem;color:#10b981;font-weight:600;margin-left:auto">$<?= number_format($b['total_amount'],2) ?></span>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<!-- Recent Bookings Table -->
<div class="card2">
    <div class="card2-head">
        <h5><i class="bi bi-journal-bookmark me-2"></i>Recent Bookings</h5>
        <a href="my_bookings.php" style="color:rgba(255,255,255,.6);font-size:.8rem;text-decoration:none">View all →</a>
    </div>
    <div style="overflow-x:auto">
        <table class="tbl">
            <thead><tr><th>Booking Ref</th><th>Flight</th><th>Route</th><th>Date</th><th>Status</th><th>Amount</th></tr></thead>
            <tbody>
            <?php if(empty($recentBookings)): ?>
            <tr><td colspan="6">
                <div class="empty-state">
                    <i class="bi bi-ticket-perforated"></i>
                    <div>No bookings yet</div>
                    <a href="search_flights.php" class="btn-sky" style="margin-top:1rem;font-size:.85rem">Search & Book a Flight</a>
                </div>
            </td></tr>
            <?php else: ?>
            <?php foreach($recentBookings as $b): ?>
            <tr>
                <td><code style="background:#f1f5f9;padding:2px 7px;border-radius:5px;font-size:.78rem"><?= $b['booking_ref'] ?></code></td>
                <td style="font-weight:700;color:#0a1628"><?= $b['flight_number'] ?></td>
                <td style="font-size:.83rem;color:#64748b"><?= $b['origin'] ?> → <?= $b['destination'] ?></td>
                <td style="font-size:.8rem;color:#94a3b8"><?= date('d M Y', strtotime($b['departure_time'])) ?></td>
                <td><span class="badge2 b-<?= $b['status'] ?>"><?= $b['status'] ?></span></td>
                <td style="font-weight:700;color:#0a1628">$<?= number_format($b['total_amount'],2) ?></td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '_foot.php'; ?>
