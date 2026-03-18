<?php
require_once '../config/db.php';
requireRole('staff');
$pageTitle = 'Bookings';
$success = $error = '';

// Confirm booking
if(isset($_GET['confirm'])) {
    $bid = (int)$_GET['confirm'];
    $conn->query("UPDATE bookings SET status='confirmed' WHERE id=$bid AND status='pending'");
    $success = 'Booking confirmed successfully!';
}

// Update status
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['update_status'])) {
    $bid = (int)$_POST['booking_id'];
    $st  = $conn->real_escape_string($_POST['status']);
    $conn->query("UPDATE bookings SET status='$st' WHERE id=$bid");
    $success = 'Status updated!';
}

$statusFilter = $conn->real_escape_string($_GET['status'] ?? '');
$search       = $conn->real_escape_string($_GET['search'] ?? '');
$where = "WHERE 1=1";
if($statusFilter) $where .= " AND b.status='$statusFilter'";
if($search)       $where .= " AND (b.booking_ref LIKE '%$search%' OR u.name LIKE '%$search%' OR f.flight_number LIKE '%$search%')";

$bookings = $conn->query("
    SELECT b.*, u.name as pname, u.email, u.phone,
           f.flight_number, f.origin, f.origin_code, f.destination, f.dest_code,
           f.departure_time, f.arrival_time
    FROM bookings b
    JOIN users u ON b.user_id=u.id
    JOIN flights f ON b.flight_id=f.id
    $where ORDER BY f.departure_time ASC
")->fetch_all(MYSQLI_ASSOC);

$counts = [];
foreach(['pending','confirmed','checked_in','cancelled','completed'] as $s)
    $counts[$s] = $conn->query("SELECT COUNT(*) as c FROM bookings WHERE status='$s'")->fetch_assoc()['c'];

include '_head.php';
?>

<div class="pg-header">
    <h1><i class="bi bi-journal-bookmark me-2"></i>Manage Bookings</h1>
    <p><?= count($bookings) ?> bookings found</p>
</div>

<?php if($success): ?><div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle me-2"></i><?= $success ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>

<!-- Status Tabs -->
<div style="display:flex;gap:.5rem;flex-wrap:wrap;margin-bottom:1rem">
    <a href="bookings.php" style="padding:.4rem 1rem;border-radius:50px;font-size:.82rem;font-weight:600;text-decoration:none;background:<?= !$statusFilter?'#1e1b4b':'#fff' ?>;color:<?= !$statusFilter?'#fff':'#64748b' ?>;border:1.5px solid <?= !$statusFilter?'#1e1b4b':'#e2e8f0' ?>">
        All <span style="opacity:.6"><?= array_sum($counts) ?></span>
    </a>
    <?php foreach($counts as $s=>$c): ?>
    <a href="?status=<?= $s ?>" style="padding:.4rem 1rem;border-radius:50px;font-size:.82rem;font-weight:600;text-decoration:none;background:<?= $statusFilter===$s?'#1e1b4b':'#fff' ?>;color:<?= $statusFilter===$s?'#fff':'#64748b' ?>;border:1.5px solid <?= $statusFilter===$s?'#1e1b4b':'#e2e8f0' ?>">
        <?= ucfirst($s) ?> <span style="opacity:.6"><?= $c ?></span>
    </a>
    <?php endforeach; ?>
</div>

<div class="search-bar">
    <i class="bi bi-search" style="color:#94a3b8"></i>
    <form method="GET" style="display:flex;gap:.6rem;flex:1;margin:0">
        <?php if($statusFilter): ?><input type="hidden" name="status" value="<?= htmlspecialchars($statusFilter) ?>"> <?php endif; ?>
        <input type="text" name="search" placeholder="Search booking ref, passenger, flight number..." value="<?= htmlspecialchars($search) ?>">
        <button type="submit" class="btn-purple" style="padding:.5rem 1rem"><i class="bi bi-search"></i></button>
        <?php if($search): ?><a href="bookings.php<?= $statusFilter?'?status='.$statusFilter:'' ?>" class="btn-gray">Clear</a><?php endif; ?>
    </form>
</div>

<div class="card2">
    <div class="card2-head">
        <h5><i class="bi bi-table me-2"></i>Bookings</h5>
        <span style="color:rgba(255,255,255,.5);font-size:.8rem"><?= count($bookings) ?> records</span>
    </div>
    <div style="overflow-x:auto">
        <table class="tbl">
            <thead><tr><th>#</th><th>Booking Ref</th><th>Passenger</th><th>Flight</th><th>Class</th><th>Pax</th><th>Amount</th><th>Departure</th><th>Status</th><th>Action</th></tr></thead>
            <tbody>
            <?php if(empty($bookings)): ?>
            <tr><td colspan="10"><div class="empty-state"><i class="bi bi-journal-x"></i>No bookings found</div></td></tr>
            <?php else: ?>
            <?php foreach($bookings as $i=>$b): ?>
            <tr>
                <td style="color:#94a3b8;font-size:.8rem"><?= $i+1 ?></td>
                <td><code style="background:#f1f5f9;padding:2px 7px;border-radius:5px;font-size:.78rem"><?= $b['booking_ref'] ?></code></td>
                <td>
                    <div style="font-weight:600;font-size:.85rem"><?= htmlspecialchars($b['pname']) ?></div>
                    <div style="font-size:.72rem;color:#94a3b8"><?= htmlspecialchars($b['email']) ?></div>
                </td>
                <td>
                    <div style="font-weight:700;color:#1e1b4b"><?= $b['flight_number'] ?></div>
                    <div style="font-size:.72rem;color:#94a3b8"><?= $b['origin_code'] ?> → <?= $b['dest_code'] ?></div>
                </td>
                <td style="font-size:.83rem;text-transform:capitalize"><?= $b['class'] ?></td>
                <td style="text-align:center;font-weight:600"><?= $b['passengers'] ?></td>
                <td style="font-weight:700">$<?= number_format($b['total_amount'],2) ?></td>
                <td style="font-size:.8rem">
                    <div style="font-weight:600"><?= date('d M Y', strtotime($b['departure_time'])) ?></div>
                    <div style="color:#94a3b8"><?= date('H:i', strtotime($b['departure_time'])) ?></div>
                </td>
                <td>
                    <form method="POST" style="margin:0">
                        <input type="hidden" name="booking_id" value="<?= $b['id'] ?>">
                        <input type="hidden" name="update_status" value="1">
                        <select name="status" onchange="this.form.submit()"
                            style="border:1.5px solid #e2e8f0;border-radius:6px;padding:3px 6px;font-size:.75rem;font-family:'DM Sans',sans-serif;background:#fff;cursor:pointer">
                            <?php foreach(['pending','confirmed','checked_in','cancelled','completed'] as $s): ?>
                            <option value="<?= $s ?>" <?= $b['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </form>
                </td>
                <td>
                    <?php if($b['status']==='confirmed'): ?>
                    <a href="checkin.php?booking_id=<?= $b['id'] ?>" class="btn-green" style="padding:.3rem .75rem;font-size:.75rem">
                        <i class="bi bi-person-check"></i> Check-In
                    </a>
                    <?php elseif($b['status']==='pending'): ?>
                    <a href="?confirm=<?= $b['id'] ?>" class="btn-purple" style="padding:.3rem .75rem;font-size:.75rem">
                        <i class="bi bi-check"></i> Confirm
                    </a>
                    <?php else: ?>
                    <span style="font-size:.75rem;color:#94a3b8">—</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '_foot.php'; ?>
