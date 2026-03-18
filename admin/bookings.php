<?php
require_once '../config/db.php';
requireRole('admin');
$pageTitle = 'Bookings';
$success=$error='';

// Update status
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['update_status'])) {
    $bid=(int)$_POST['booking_id']; $st=$conn->real_escape_string($_POST['status']);
    $conn->query("UPDATE bookings SET status='$st' WHERE id=$bid");
    $success='Booking status updated!';
}

// Delete
if(isset($_GET['delete'])) {
    $bid=(int)$_GET['delete'];
    $conn->query("DELETE FROM bookings WHERE id=$bid");
    $success='Booking deleted.';
}

$statusFilter = $conn->real_escape_string($_GET['status'] ?? '');
$search       = $conn->real_escape_string($_GET['search'] ?? '');
$where = "WHERE 1=1";
if($statusFilter) $where .= " AND b.status='$statusFilter'";
if($search)       $where .= " AND (b.booking_ref LIKE '%$search%' OR u.name LIKE '%$search%' OR f.flight_number LIKE '%$search%')";

$bookings = $conn->query("
    SELECT b.*, u.name as pname, u.email,
           f.flight_number, f.origin, f.destination, f.departure_time
    FROM bookings b
    JOIN users u ON b.user_id=u.id
    JOIN flights f ON b.flight_id=f.id
    $where ORDER BY b.booked_at DESC
")->fetch_all(MYSQLI_ASSOC);

$counts = [];
foreach(['pending','confirmed','cancelled','completed','checked_in'] as $s)
    $counts[$s] = $conn->query("SELECT COUNT(*) as c FROM bookings WHERE status='$s'")->fetch_assoc()['c'];

include '_head.php';
?>

<div class="pg-header">
    <h1><i class="bi bi-journal-bookmark me-2"></i>Manage Bookings</h1>
    <p><?=count($bookings)?> bookings found</p>
</div>

<?php if($success): ?><div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle me-2"></i><?=$success?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>

<!-- Status filter tabs -->
<div style="display:flex;gap:.5rem;flex-wrap:wrap;margin-bottom:1rem">
    <a href="bookings.php" style="padding:.4rem 1rem;border-radius:50px;font-size:.82rem;font-weight:600;text-decoration:none;background:<?=!$statusFilter?'#0a1628':'#fff'?>;color:<?=!$statusFilter?'#fff':'#64748b'?>;border:1.5px solid <?=!$statusFilter?'#0a1628':'#e2e8f0'?>">
        All <span style="margin-left:4px;opacity:.7"><?=array_sum($counts)?></span>
    </a>
    <?php foreach($counts as $s=>$c): ?>
    <a href="?status=<?=$s?>" style="padding:.4rem 1rem;border-radius:50px;font-size:.82rem;font-weight:600;text-decoration:none;background:<?=$statusFilter===$s?'#0a1628':'#fff'?>;color:<?=$statusFilter===$s?'#fff':'#64748b'?>;border:1.5px solid <?=$statusFilter===$s?'#0a1628':'#e2e8f0'?>">
        <?=ucfirst($s)?> <span style="margin-left:4px;opacity:.7"><?=$c?></span>
    </a>
    <?php endforeach; ?>
</div>

<!-- Search -->
<div class="search-bar">
    <i class="bi bi-search" style="color:#94a3b8"></i>
    <form method="GET" style="display:flex;gap:.6rem;flex:1;margin:0">
        <?php if($statusFilter): ?><input type="hidden" name="status" value="<?=htmlspecialchars($statusFilter)?>"> <?php endif; ?>
        <input type="text" name="search" placeholder="Search by booking ref, passenger name, flight number..." value="<?=htmlspecialchars($search)?>">
        <button type="submit" class="btn-primary2" style="padding:.55rem 1.1rem"><i class="bi bi-search"></i></button>
        <?php if($search): ?><a href="bookings.php<?=$statusFilter?'?status='.$statusFilter:''?>" class="btn-secondary2">Clear</a><?php endif; ?>
    </form>
</div>

<div class="card2">
    <div class="card2-head">
        <h5><i class="bi bi-table me-2"></i>Bookings</h5>
        <span style="color:rgba(255,255,255,.5);font-size:.8rem"><?=count($bookings)?> records</span>
    </div>
    <div style="overflow-x:auto">
        <table class="tbl">
            <thead><tr>
                <th>#</th><th>Booking Ref</th><th>Passenger</th><th>Flight</th>
                <th>Class</th><th>Pax</th><th>Amount</th><th>Date</th><th>Status</th><th>Actions</th>
            </tr></thead>
            <tbody>
            <?php if(empty($bookings)): ?>
                <tr><td colspan="10"><div class="empty-state"><i class="bi bi-journal-x"></i>No bookings found</div></td></tr>
            <?php else: ?>
            <?php foreach($bookings as $i=>$b): ?>
            <tr>
                <td style="color:#94a3b8;font-size:.8rem"><?=$i+1?></td>
                <td><code style="background:#f1f5f9;padding:2px 7px;border-radius:5px;font-size:.78rem"><?=$b['booking_ref']?></code></td>
                <td>
                    <div style="font-weight:600"><?=htmlspecialchars($b['pname'])?></div>
                    <div style="font-size:.72rem;color:#94a3b8"><?=htmlspecialchars($b['email'])?></div>
                </td>
                <td>
                    <div style="font-weight:700;color:#0a1628"><?=$b['flight_number']?></div>
                    <div style="font-size:.72rem;color:#94a3b8"><?=$b['origin']?> → <?=$b['destination']?></div>
                    <div style="font-size:.7rem;color:#94a3b8"><?=date('d M, H:i',strtotime($b['departure_time']))?></div>
                </td>
                <td><span style="text-transform:capitalize;font-size:.83rem"><?=$b['class']?></span></td>
                <td style="text-align:center;font-weight:600"><?=$b['passengers']?></td>
                <td style="font-weight:700;color:#0a1628">$<?=number_format($b['total_amount'],2)?></td>
                <td style="font-size:.8rem;color:#64748b"><?=date('d M Y',strtotime($b['booked_at']))?></td>
                <td>
                    <!-- Inline status update -->
                    <form method="POST" style="margin:0">
                        <input type="hidden" name="booking_id" value="<?=$b['id']?>">
                        <input type="hidden" name="update_status" value="1">
                        <select name="status" onchange="this.form.submit()"
                            style="border:1.5px solid #e2e8f0;border-radius:6px;padding:3px 6px;font-size:.75rem;font-family:'DM Sans',sans-serif;background:#fff;cursor:pointer">
                            <?php foreach(['pending','confirmed','cancelled','completed','checked_in'] as $s): ?>
                            <option value="<?=$s?>" <?=$b['status']===$s?'selected':''?>><?=ucfirst($s)?></option>
                            <?php endforeach; ?>
                        </select>
                    </form>
                </td>
                <td>
                    <a href="?delete=<?=$b['id']?>" class="btn-icon btn-del" title="Delete"
                       data-confirm="Delete booking <?=$b['booking_ref']?>?"><i class="bi bi-trash"></i></a>
                </td>
            </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include '_foot.php'; ?>
