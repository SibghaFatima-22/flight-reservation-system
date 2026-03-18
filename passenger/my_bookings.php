<?php
require_once '../config/db.php';
requireRole('passenger');
$pageTitle = 'My Bookings';
$uid = $_SESSION['user_id'];
$success = '';

// Show success message after booking
if(isset($_SESSION['booking_success'])) {
    $success = 'Booking confirmed! Reference: <strong>'.$_SESSION['booking_success'].'</strong> ✈️';
    unset($_SESSION['booking_success']);
}

// Cancel booking
if(isset($_GET['cancel'])) {
    $bid = (int)$_GET['cancel'];
    $booking = $conn->query("SELECT * FROM bookings WHERE id=$bid AND user_id=$uid")->fetch_assoc();
    if($booking && in_array($booking['status'],['pending','confirmed'])) {
        $conn->query("UPDATE bookings SET status='cancelled' WHERE id=$bid");
        $success = 'Booking cancelled successfully.';
    }
}

$statusFilter = $conn->real_escape_string($_GET['status'] ?? '');
$where = "WHERE b.user_id=$uid";
if($statusFilter) $where .= " AND b.status='$statusFilter'";

$bookings = $conn->query("
    SELECT b.*, f.flight_number, f.airline, f.origin, f.origin_code,
           f.destination, f.dest_code, f.departure_time, f.arrival_time,
           f.aircraft, p.status as pay_status, p.method as pay_method
    FROM bookings b
    JOIN flights f ON b.flight_id=f.id
    LEFT JOIN payments p ON p.booking_id=b.id
    $where ORDER BY b.booked_at DESC
")->fetch_all(MYSQLI_ASSOC);

$counts = [];
foreach(['pending','confirmed','cancelled','completed','checked_in'] as $s)
    $counts[$s] = $conn->query("SELECT COUNT(*) as c FROM bookings WHERE user_id=$uid AND status='$s'")->fetch_assoc()['c'];

include '_head.php';
?>

<div class="pg-header">
    <div style="display:flex;justify-content:space-between;align-items:center">
        <div>
            <h1><i class="bi bi-ticket-perforated me-2"></i>My Bookings</h1>
            <p><?= count($bookings) ?> booking(s) found</p>
        </div>
        <a href="search_flights.php" class="btn-sky"><i class="bi bi-search"></i> Find Flights</a>
    </div>
</div>

<?php if($success): ?>
<div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle me-2"></i><?= $success ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>

<!-- Filter tabs -->
<div style="display:flex;gap:.5rem;flex-wrap:wrap;margin-bottom:1.25rem">
    <a href="my_bookings.php" style="padding:.4rem 1rem;border-radius:50px;font-size:.82rem;font-weight:600;text-decoration:none;background:<?= !$statusFilter?'#0a1628':'#fff' ?>;color:<?= !$statusFilter?'#fff':'#64748b' ?>;border:1.5px solid <?= !$statusFilter?'#0a1628':'#e2e8f0' ?>">
        All <span style="opacity:.6"><?= array_sum($counts) ?></span>
    </a>
    <?php foreach($counts as $s=>$c): if($c<1 && !($statusFilter===$s)) continue; ?>
    <a href="?status=<?= $s ?>" style="padding:.4rem 1rem;border-radius:50px;font-size:.82rem;font-weight:600;text-decoration:none;background:<?= $statusFilter===$s?'#0a1628':'#fff' ?>;color:<?= $statusFilter===$s?'#fff':'#64748b' ?>;border:1.5px solid <?= $statusFilter===$s?'#0a1628':'#e2e8f0' ?>">
        <?= ucfirst($s) ?> <span style="opacity:.6"><?= $c ?></span>
    </a>
    <?php endforeach; ?>
</div>

<?php if(empty($bookings)): ?>
<div style="background:#fff;border-radius:14px;padding:3rem;text-align:center;border:1px solid #e2e8f0">
    <i class="bi bi-ticket-perforated" style="font-size:3rem;color:#e2e8f0;display:block;margin-bottom:1rem"></i>
    <h5 style="color:#475569">No bookings yet</h5>
    <p style="color:#94a3b8;font-size:.9rem">Search for flights and book your first trip!</p>
    <a href="search_flights.php" class="btn-sky" style="margin-top:.75rem">Search Flights</a>
</div>
<?php else: ?>
<?php foreach($bookings as $b): ?>
<div style="background:#fff;border:1.5px solid <?= $b['status']==='cancelled'?'#fecaca':'#e2e8f0' ?>;border-radius:14px;padding:1.25rem 1.5rem;margin-bottom:.85rem;opacity:<?= $b['status']==='cancelled'?.65:1 ?>">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:1rem">
        <div>
            <div style="font-size:.72rem;color:#94a3b8;font-weight:700;text-transform:uppercase;letter-spacing:.08em;margin-bottom:4px">
                <?= htmlspecialchars($b['flight_number']) ?> · <?= htmlspecialchars($b['airline']) ?> · <?= ucfirst($b['class']) ?>
            </div>
            <div style="font-family:'Bebas Neue',sans-serif;font-size:1.7rem;color:#0a1628;letter-spacing:.05em">
                <?= htmlspecialchars($b['origin_code']) ?>
                <span style="color:#1e6fff;margin:0 .4rem;font-size:1.2rem"><i class="bi bi-arrow-right"></i></span>
                <?= htmlspecialchars($b['dest_code']) ?>
            </div>
            <div style="font-size:.82rem;color:#64748b"><?= htmlspecialchars($b['origin']) ?> → <?= htmlspecialchars($b['destination']) ?></div>
            <div style="display:flex;gap:1rem;margin-top:.4rem;flex-wrap:wrap">
                <span style="font-size:.8rem;color:#64748b"><i class="bi bi-calendar3 me-1"></i><?= date('d M Y', strtotime($b['departure_time'])) ?></span>
                <span style="font-size:.8rem;color:#64748b"><i class="bi bi-clock me-1"></i><?= date('H:i', strtotime($b['departure_time'])) ?> → <?= date('H:i', strtotime($b['arrival_time'])) ?></span>
                <span style="font-size:.8rem;color:#64748b"><i class="bi bi-airplane me-1"></i><?= htmlspecialchars($b['aircraft']) ?></span>
                <span style="font-size:.8rem;color:#64748b"><i class="bi bi-people me-1"></i><?= $b['passengers'] ?> pax</span>
            </div>
        </div>
        <div style="text-align:right">
            <span class="badge2 b-<?= $b['status'] ?>"><?= $b['status'] ?></span>
            <div style="font-family:'Bebas Neue',sans-serif;font-size:1.5rem;color:#0a1628;letter-spacing:.03em;margin-top:.4rem">
                $<?= number_format($b['total_amount'],2) ?>
            </div>
            <?php if($b['pay_status']): ?>
            <div style="font-size:.75rem;color:#10b981"><i class="bi bi-check-circle me-1"></i><?= ucfirst($b['pay_status']) ?></div>
            <?php endif; ?>
        </div>
    </div>
    <div style="display:flex;justify-content:space-between;align-items:center;margin-top:.85rem;padding-top:.75rem;border-top:1px solid #f1f5f9;flex-wrap:wrap;gap:.5rem">
        <code style="background:#f1f5f9;padding:3px 10px;border-radius:6px;font-size:.8rem"><?= $b['booking_ref'] ?></code>
        <div style="display:flex;gap:.5rem;font-size:.75rem;color:#94a3b8">
            Booked <?= date('d M Y', strtotime($b['booked_at'])) ?>
        </div>
        <?php if(in_array($b['status'],['pending','confirmed'])): ?>
        <a href="?cancel=<?= $b['id'] ?>"
           onclick="return confirm('Cancel booking <?= $b['booking_ref'] ?>? This cannot be undone.')"
           style="background:#fee2e2;color:#dc2626;border:none;padding:.35rem .85rem;border-radius:7px;font-size:.8rem;font-weight:600;text-decoration:none">
            <i class="bi bi-x-circle me-1"></i>Cancel
        </a>
        <?php endif; ?>
    </div>
</div>
<?php endforeach; ?>
<?php endif; ?>

<?php include '_foot.php'; ?>
