<?php
require_once '../config/db.php';
requireRole('staff');
$pageTitle = 'Flight Status';
$success = '';

// Update flight status
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['update_flight'])) {
    $fid = (int)$_POST['flight_id'];
    $st  = $conn->real_escape_string($_POST['status']);
    $conn->query("UPDATE flights SET status='$st' WHERE id=$fid");
    $success = 'Flight status updated!';
}

$search = $conn->real_escape_string($_GET['search'] ?? '');
$where  = $search ? "WHERE flight_number LIKE '%$search%' OR origin LIKE '%$search%' OR destination LIKE '%$search%'" : "WHERE departure_time >= DATE_SUB(NOW(), INTERVAL 1 DAY)";

$flights = $conn->query("
    SELECT f.*, COUNT(b.id) as total_booked,
           SUM(b.status='checked_in') as checked_in_count,
           SUM(b.status='confirmed')  as confirmed_count
    FROM flights f
    LEFT JOIN bookings b ON f.id=b.flight_id AND b.status NOT IN ('cancelled')
    $where
    GROUP BY f.id ORDER BY f.departure_time ASC
")->fetch_all(MYSQLI_ASSOC);

include '_head.php';
?>

<div class="pg-header">
    <h1><i class="bi bi-airplane me-2"></i>Flight Status</h1>
    <p>View and update status for all flights</p>
</div>

<?php if($success): ?>
<div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle me-2"></i><?= $success ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>

<div class="search-bar">
    <i class="bi bi-search" style="color:#94a3b8"></i>
    <form method="GET" style="display:flex;gap:.6rem;flex:1;margin:0">
        <input type="text" name="search" placeholder="Search flight number, origin or destination..." value="<?= htmlspecialchars($search) ?>">
        <button type="submit" class="btn-purple" style="padding:.5rem 1rem"><i class="bi bi-search"></i></button>
        <?php if($search): ?><a href="flights.php" class="btn-gray">Show All</a><?php endif; ?>
    </form>
</div>

<div class="card2">
    <div class="card2-head">
        <h5><i class="bi bi-table me-2"></i>Flights</h5>
        <span style="color:rgba(255,255,255,.5);font-size:.8rem"><?= count($flights) ?> flights</span>
    </div>
    <div style="overflow-x:auto">
        <table class="tbl">
            <thead><tr>
                <th>Flight</th><th>Route</th><th>Departure</th><th>Arrival</th>
                <th>Aircraft</th><th>Booked</th><th>Checked In</th><th>Status</th>
            </tr></thead>
            <tbody>
            <?php if(empty($flights)): ?>
            <tr><td colspan="8"><div class="empty-state"><i class="bi bi-airplane"></i>No flights found</div></td></tr>
            <?php else: ?>
            <?php foreach($flights as $f): ?>
            <tr>
                <td>
                    <div style="font-weight:700;color:#1e1b4b"><?= htmlspecialchars($f['flight_number']) ?></div>
                    <div style="font-size:.72rem;color:#94a3b8"><?= htmlspecialchars($f['airline']) ?></div>
                </td>
                <td>
                    <div style="font-weight:600;font-size:.88rem">
                        <span style="color:#7c3aed"><?= $f['origin_code'] ?></span>
                        <i class="bi bi-arrow-right" style="color:#94a3b8;margin:0 3px;font-size:.75rem"></i>
                        <span style="color:#7c3aed"><?= $f['dest_code'] ?></span>
                    </div>
                    <div style="font-size:.72rem;color:#94a3b8"><?= htmlspecialchars($f['origin']) ?> → <?= htmlspecialchars($f['destination']) ?></div>
                </td>
                <td style="font-size:.83rem">
                    <div style="font-weight:600"><?= date('d M Y', strtotime($f['departure_time'])) ?></div>
                    <div style="color:#94a3b8"><?= date('H:i', strtotime($f['departure_time'])) ?></div>
                </td>
                <td style="font-size:.83rem">
                    <div style="font-weight:600"><?= date('d M Y', strtotime($f['arrival_time'])) ?></div>
                    <div style="color:#94a3b8"><?= date('H:i', strtotime($f['arrival_time'])) ?></div>
                </td>
                <td style="font-size:.82rem"><?= htmlspecialchars($f['aircraft']) ?></td>
                <td style="font-weight:700;text-align:center"><?= $f['total_booked'] ?></td>
                <td style="text-align:center">
                    <span style="font-weight:700;color:#10b981"><?= $f['checked_in_count'] ?></span>
                    <span style="color:#94a3b8;font-size:.8rem">/<?= $f['total_booked'] ?></span>
                </td>
                <td>
                    <form method="POST" style="margin:0">
                        <input type="hidden" name="flight_id" value="<?= $f['id'] ?>">
                        <input type="hidden" name="update_flight" value="1">
                        <select name="status" onchange="this.form.submit()"
                            style="border:1.5px solid #e2e8f0;border-radius:6px;padding:3px 6px;font-size:.75rem;font-family:'DM Sans',sans-serif;background:#fff;cursor:pointer">
                            <?php foreach(['scheduled','boarding','departed','arrived','cancelled','delayed'] as $s): ?>
                            <option value="<?= $s ?>" <?= $f['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </form>
                </td>
            </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '_foot.php'; ?>
