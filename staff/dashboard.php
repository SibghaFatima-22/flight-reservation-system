<?php
require_once '../config/db.php';
requireRole('staff');
$pageTitle = 'Staff Dashboard';

$todayCheckins   = $conn->query("SELECT COUNT(*) as c FROM bookings WHERE status='checked_in' AND DATE(updated_at)=CURDATE()")->fetch_assoc()['c'];
$pendingBookings = $conn->query("SELECT COUNT(*) as c FROM bookings WHERE status='pending'")->fetch_assoc()['c'];
$confirmedToday  = $conn->query("SELECT COUNT(*) as c FROM bookings WHERE status='confirmed'")->fetch_assoc()['c'];
$todayFlights    = $conn->query("SELECT COUNT(*) as c FROM flights WHERE DATE(departure_time)=CURDATE()")->fetch_assoc()['c'];

// Today's departing flights
$departingFlights = $conn->query("
    SELECT f.*, COUNT(b.id) as total_booked,
           SUM(b.status='checked_in') as checked_in_count
    FROM flights f
    LEFT JOIN bookings b ON f.id=b.flight_id AND b.status NOT IN ('cancelled')
    WHERE DATE(f.departure_time) = CURDATE() OR DATE(f.departure_time) = DATE_ADD(CURDATE(), INTERVAL 1 DAY)
    GROUP BY f.id
    ORDER BY f.departure_time ASC LIMIT 8
")->fetch_all(MYSQLI_ASSOC);

// Recent check-ins
$recentCheckins = $conn->query("
    SELECT b.*, u.name as pname, f.flight_number, f.origin, f.destination, f.departure_time
    FROM bookings b
    JOIN users u ON b.user_id=u.id
    JOIN flights f ON b.flight_id=f.id
    WHERE b.status='checked_in'
    ORDER BY b.updated_at DESC LIMIT 6
")->fetch_all(MYSQLI_ASSOC);

// Pending bookings needing attention
$pendingList = $conn->query("
    SELECT b.*, u.name as pname, f.flight_number, f.departure_time, f.origin, f.destination
    FROM bookings b
    JOIN users u ON b.user_id=u.id
    JOIN flights f ON b.flight_id=f.id
    WHERE b.status='pending'
    ORDER BY f.departure_time ASC LIMIT 5
")->fetch_all(MYSQLI_ASSOC);

include '_head.php';
?>

<div class="pg-header">
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem">
        <div>
            <h1><i class="bi bi-speedometer2 me-2"></i>Staff Dashboard</h1>
            <p>Good <?= date('H')<12?'morning':(date('H')<17?'afternoon':'evening') ?>, <?= htmlspecialchars(explode(' ',$_SESSION['name'])[0]) ?>! — <?= date('l, d F Y') ?></p>
        </div>
        <a href="checkin.php" class="btn-green" style="font-size:.9rem;padding:.65rem 1.25rem">
            <i class="bi bi-person-check"></i> Start Check-In
        </a>
    </div>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon ic-green"><i class="bi bi-person-check-fill"></i></div>
            <div><div class="stat-val"><?= $todayCheckins ?></div><div class="stat-lbl">Today's Check-ins</div></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon ic-amber"><i class="bi bi-hourglass-split"></i></div>
            <div><div class="stat-val"><?= $pendingBookings ?></div><div class="stat-lbl">Pending</div></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon ic-blue"><i class="bi bi-journal-check"></i></div>
            <div><div class="stat-val"><?= $confirmedToday ?></div><div class="stat-lbl">Confirmed</div></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon ic-purple"><i class="bi bi-airplane-fill"></i></div>
            <div><div class="stat-val"><?= $todayFlights ?></div><div class="stat-lbl">Today's Flights</div></div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Today's & Tomorrow's Flights -->
    <div class="col-lg-6">
        <div class="card2">
            <div class="card2-head">
                <h5><i class="bi bi-airplane me-2"></i>Departing Flights</h5>
                <a href="flights.php" style="color:rgba(255,255,255,.6);font-size:.8rem;text-decoration:none">View all →</a>
            </div>
            <div class="card2-body" style="padding:.75rem">
                <?php if(empty($departingFlights)): ?>
                <div class="empty-state"><i class="bi bi-airplane"></i>No flights today</div>
                <?php else: ?>
                <?php foreach($departingFlights as $f): ?>
                <div style="display:flex;align-items:center;gap:.75rem;padding:.7rem .75rem;border-radius:10px;border:1px solid #e2e8f0;margin-bottom:6px;transition:background .15s"
                     onmouseover="this.style.background='#faf5ff'" onmouseout="this.style.background=''">
                    <div style="width:40px;height:40px;border-radius:9px;background:#ede9fe;color:#7c3aed;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <i class="bi bi-airplane-fill"></i>
                    </div>
                    <div style="flex:1;min-width:0">
                        <div style="font-weight:700;font-size:.875rem;color:#0a1628">
                            <?= $f['flight_number'] ?>
                            <span style="font-weight:400;color:#94a3b8;font-size:.8rem"> <?= $f['origin_code'] ?> → <?= $f['dest_code'] ?></span>
                        </div>
                        <div style="font-size:.75rem;color:#94a3b8"><?= date('d M, H:i', strtotime($f['departure_time'])) ?></div>
                    </div>
                    <div style="text-align:right;flex-shrink:0">
                        <div style="font-size:.78rem;color:#64748b">
                            <span style="color:#10b981;font-weight:700"><?= $f['checked_in_count'] ?></span>/<?= $f['total_booked'] ?> checked in
                        </div>
                        <span class="badge2 b-<?= $f['status'] ?>" style="font-size:.62rem"><?= $f['status'] ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Pending bookings -->
        <?php if(!empty($pendingList)): ?>
        <div class="card2">
            <div class="card2-head">
                <h5><i class="bi bi-hourglass me-2"></i>Pending Bookings</h5>
                <a href="bookings.php?status=pending" style="color:rgba(255,255,255,.6);font-size:.8rem;text-decoration:none">View all →</a>
            </div>
            <div style="overflow-x:auto">
                <table class="tbl">
                    <thead><tr><th>Ref</th><th>Passenger</th><th>Flight</th><th>Action</th></tr></thead>
                    <tbody>
                    <?php foreach($pendingList as $b): ?>
                    <tr>
                        <td><code style="background:#f1f5f9;padding:2px 6px;border-radius:5px;font-size:.75rem"><?= $b['booking_ref'] ?></code></td>
                        <td style="font-weight:600;font-size:.85rem"><?= htmlspecialchars($b['pname']) ?></td>
                        <td>
                            <div style="font-weight:600;font-size:.82rem"><?= $b['flight_number'] ?></div>
                            <div style="font-size:.72rem;color:#94a3b8"><?= date('d M', strtotime($b['departure_time'])) ?></div>
                        </td>
                        <td>
                            <a href="bookings.php?confirm=<?= $b['id'] ?>" class="btn-green" style="padding:.3rem .7rem;font-size:.75rem">
                                <i class="bi bi-check"></i> Confirm
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Recent Check-ins + Quick Actions -->
    <div class="col-lg-6">
        <div class="card2">
            <div class="card2-head">
                <h5><i class="bi bi-person-check me-2"></i>Recent Check-ins</h5>
            </div>
            <div style="overflow-x:auto">
                <table class="tbl">
                    <thead><tr><th>Passenger</th><th>Flight</th><th>Route</th><th>Departure</th></tr></thead>
                    <tbody>
                    <?php if(empty($recentCheckins)): ?>
                    <tr><td colspan="4"><div class="empty-state"><i class="bi bi-person-check"></i>No check-ins yet today</div></td></tr>
                    <?php else: ?>
                    <?php foreach($recentCheckins as $b): ?>
                    <tr>
                        <td>
                            <div style="display:flex;align-items:center;gap:7px">
                                <div style="width:30px;height:30px;border-radius:50%;background:#d1fae5;color:#065f46;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.75rem;flex-shrink:0">
                                    <?= strtoupper(substr($b['pname'],0,1)) ?>
                                </div>
                                <span style="font-weight:600;font-size:.85rem"><?= htmlspecialchars($b['pname']) ?></span>
                            </div>
                        </td>
                        <td style="font-weight:700;font-size:.85rem"><?= $b['flight_number'] ?></td>
                        <td style="font-size:.78rem;color:#64748b"><?= $b['origin'] ?> → <?= $b['destination'] ?></td>
                        <td style="font-size:.78rem;color:#94a3b8"><?= date('d M, H:i', strtotime($b['departure_time'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card2">
            <div class="card2-head"><h5><i class="bi bi-lightning-charge me-2"></i>Quick Actions</h5></div>
            <div class="card2-body">
                <div class="row g-2">
                    <div class="col-6">
                        <a href="checkin.php" style="display:flex;flex-direction:column;align-items:center;gap:.5rem;padding:1.1rem;background:#d1fae5;border-radius:12px;text-decoration:none;transition:all .2s"
                           onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform=''">
                            <i class="bi bi-person-check-fill" style="font-size:1.5rem;color:#065f46"></i>
                            <span style="font-size:.82rem;font-weight:700;color:#065f46">Check-In Passenger</span>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="bookings.php" style="display:flex;flex-direction:column;align-items:center;gap:.5rem;padding:1.1rem;background:#ede9fe;border-radius:12px;text-decoration:none;transition:all .2s"
                           onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform=''">
                            <i class="bi bi-journal-bookmark-fill" style="font-size:1.5rem;color:#5b21b6"></i>
                            <span style="font-size:.82rem;font-weight:700;color:#5b21b6">Manage Bookings</span>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="flights.php" style="display:flex;flex-direction:column;align-items:center;gap:.5rem;padding:1.1rem;background:#dbeafe;border-radius:12px;text-decoration:none;transition:all .2s"
                           onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform=''">
                            <i class="bi bi-airplane-fill" style="font-size:1.5rem;color:#1d4ed8"></i>
                            <span style="font-size:.82rem;font-weight:700;color:#1d4ed8">Flight Status</span>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="bookings.php?status=pending" style="display:flex;flex-direction:column;align-items:center;gap:.5rem;padding:1.1rem;background:#fef3c7;border-radius:12px;text-decoration:none;transition:all .2s"
                           onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform=''">
                            <i class="bi bi-hourglass-split" style="font-size:1.5rem;color:#92400e"></i>
                            <span style="font-size:.82rem;font-weight:700;color:#92400e">Pending Bookings</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '_foot.php'; ?>
