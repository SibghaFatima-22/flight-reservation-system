<?php
require_once '../config/db.php';
requireRole('admin');
$pageTitle='Payments';
$success=$error='';

// Update payment status
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['update_payment'])) {
    $pid=(int)$_POST['payment_id']; $st=$conn->real_escape_string($_POST['status']);
    $paidAt = $st==='completed' ? ",paid_at=NOW()" : '';
    $conn->query("UPDATE payments SET status='$st'$paidAt WHERE id=$pid");
    $success='Payment status updated!';
}

$statusFilter=$conn->real_escape_string($_GET['status']??'');
$search=$conn->real_escape_string($_GET['search']??'');
$where="WHERE 1=1";
if($statusFilter) $where.=" AND p.status='$statusFilter'";
if($search)       $where.=" AND (b.booking_ref LIKE '%$search%' OR u.name LIKE '%$search%')";

$payments=$conn->query("
    SELECT p.*, b.booking_ref, b.total_amount,
           u.name as pname, u.email,
           f.flight_number, f.origin, f.destination
    FROM payments p
    JOIN bookings b ON p.booking_id=b.id
    JOIN users u ON b.user_id=u.id
    JOIN flights f ON b.flight_id=f.id
    $where ORDER BY p.created_at DESC
")->fetch_all(MYSQLI_ASSOC);

$totalRev=$conn->query("SELECT COALESCE(SUM(amount),0) as t FROM payments WHERE status='completed'")->fetch_assoc()['t'];
$pendRev =$conn->query("SELECT COALESCE(SUM(amount),0) as t FROM payments WHERE status='pending'")->fetch_assoc()['t'];
$counts=[];
foreach(['pending','completed','failed','refunded'] as $s)
    $counts[$s]=$conn->query("SELECT COUNT(*) as c FROM payments WHERE status='$s'")->fetch_assoc()['c'];

include '_head.php';
?>

<div class="pg-header">
    <h1><i class="bi bi-credit-card me-2"></i>Payments</h1>
    <p><?=count($payments)?> payment records</p>
</div>

<?php if($success): ?><div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle me-2"></i><?=$success?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>

<!-- Revenue Summary -->
<div class="row g-3 mb-3">
    <div class="col-sm-6 col-md-3">
        <div style="background:#fff;border-radius:12px;padding:1.1rem 1.25rem;border:1px solid #e2e8f0;box-shadow:0 2px 8px rgba(0,0,0,.05)">
            <div style="font-size:.7rem;text-transform:uppercase;letter-spacing:.08em;color:#94a3b8;font-weight:700;margin-bottom:4px">Total Revenue</div>
            <div style="font-family:'Bebas Neue',sans-serif;font-size:1.8rem;color:#10b981;letter-spacing:.03em">$<?=number_format($totalRev,2)?></div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div style="background:#fff;border-radius:12px;padding:1.1rem 1.25rem;border:1px solid #e2e8f0;box-shadow:0 2px 8px rgba(0,0,0,.05)">
            <div style="font-size:.7rem;text-transform:uppercase;letter-spacing:.08em;color:#94a3b8;font-weight:700;margin-bottom:4px">Pending</div>
            <div style="font-family:'Bebas Neue',sans-serif;font-size:1.8rem;color:#f59e0b;letter-spacing:.03em">$<?=number_format($pendRev,2)?></div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div style="background:#fff;border-radius:12px;padding:1.1rem 1.25rem;border:1px solid #e2e8f0;box-shadow:0 2px 8px rgba(0,0,0,.05)">
            <div style="font-size:.7rem;text-transform:uppercase;letter-spacing:.08em;color:#94a3b8;font-weight:700;margin-bottom:4px">Completed</div>
            <div style="font-family:'Bebas Neue',sans-serif;font-size:1.8rem;color:#0a1628;letter-spacing:.03em"><?=$counts['completed']?></div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div style="background:#fff;border-radius:12px;padding:1.1rem 1.25rem;border:1px solid #e2e8f0;box-shadow:0 2px 8px rgba(0,0,0,.05)">
            <div style="font-size:.7rem;text-transform:uppercase;letter-spacing:.08em;color:#94a3b8;font-weight:700;margin-bottom:4px">Failed/Refunded</div>
            <div style="font-family:'Bebas Neue',sans-serif;font-size:1.8rem;color:#ef4444;letter-spacing:.03em"><?=$counts['failed']+$counts['refunded']?></div>
        </div>
    </div>
</div>

<!-- Status tabs -->
<div style="display:flex;gap:.5rem;flex-wrap:wrap;margin-bottom:1rem">
    <a href="payments.php" style="padding:.4rem 1rem;border-radius:50px;font-size:.82rem;font-weight:600;text-decoration:none;background:<?=!$statusFilter?'#0a1628':'#fff'?>;color:<?=!$statusFilter?'#fff':'#64748b'?>;border:1.5px solid <?=!$statusFilter?'#0a1628':'#e2e8f0'?>">All</a>
    <?php foreach($counts as $s=>$c): ?>
    <a href="?status=<?=$s?>" style="padding:.4rem 1rem;border-radius:50px;font-size:.82rem;font-weight:600;text-decoration:none;background:<?=$statusFilter===$s?'#0a1628':'#fff'?>;color:<?=$statusFilter===$s?'#fff':'#64748b'?>;border:1.5px solid <?=$statusFilter===$s?'#0a1628':'#e2e8f0'?>">
        <?=ucfirst($s)?> <span style="opacity:.6"><?=$c?></span>
    </a>
    <?php endforeach; ?>
</div>

<div class="search-bar">
    <i class="bi bi-search" style="color:#94a3b8"></i>
    <form method="GET" style="display:flex;gap:.6rem;flex:1;margin:0">
        <?php if($statusFilter): ?><input type="hidden" name="status" value="<?=htmlspecialchars($statusFilter)?>"> <?php endif; ?>
        <input type="text" name="search" placeholder="Search by booking ref or passenger name..." value="<?=htmlspecialchars($search)?>">
        <button type="submit" class="btn-primary2" style="padding:.55rem 1.1rem"><i class="bi bi-search"></i></button>
        <?php if($search): ?><a href="payments.php<?=$statusFilter?'?status='.$statusFilter:''?>" class="btn-secondary2">Clear</a><?php endif; ?>
    </form>
</div>

<div class="card2">
    <div class="card2-head">
        <h5><i class="bi bi-credit-card me-2"></i>Payment Records</h5>
        <span style="color:rgba(255,255,255,.5);font-size:.8rem"><?=count($payments)?> records</span>
    </div>
    <div style="overflow-x:auto">
        <table class="tbl">
            <thead><tr>
                <th>#</th><th>Booking Ref</th><th>Passenger</th><th>Flight</th>
                <th>Method</th><th>Amount</th><th>Date</th><th>Status</th><th>Update</th>
            </tr></thead>
            <tbody>
            <?php if(empty($payments)): ?>
                <tr><td colspan="9"><div class="empty-state"><i class="bi bi-credit-card"></i>No payment records yet</div></td></tr>
            <?php else: ?>
            <?php foreach($payments as $i=>$p): ?>
            <tr>
                <td style="color:#94a3b8;font-size:.8rem"><?=$i+1?></td>
                <td><code style="background:#f1f5f9;padding:2px 7px;border-radius:5px;font-size:.78rem"><?=$p['booking_ref']?></code></td>
                <td>
                    <div style="font-weight:600;font-size:.85rem"><?=htmlspecialchars($p['pname'])?></div>
                    <div style="font-size:.72rem;color:#94a3b8"><?=htmlspecialchars($p['email'])?></div>
                </td>
                <td>
                    <div style="font-weight:600;font-size:.85rem"><?=$p['flight_number']?></div>
                    <div style="font-size:.72rem;color:#94a3b8"><?=$p['origin']?> → <?=$p['destination']?></div>
                </td>
                <td style="font-size:.83rem;text-transform:capitalize"><?=str_replace('_',' ',$p['method'])?></td>
                <td style="font-weight:700;color:#0a1628">$<?=number_format($p['amount'],2)?></td>
                <td style="font-size:.8rem;color:#94a3b8"><?=date('d M Y',strtotime($p['created_at']))?></td>
                <td><span class="badge2 b-<?=$p['status']?>"><?=$p['status']?></span></td>
                <td>
                    <form method="POST" style="margin:0">
                        <input type="hidden" name="payment_id" value="<?=$p['id']?>">
                        <input type="hidden" name="update_payment" value="1">
                        <select name="status" onchange="this.form.submit()"
                            style="border:1.5px solid #e2e8f0;border-radius:6px;padding:3px 6px;font-size:.75rem;font-family:'DM Sans',sans-serif;background:#fff;cursor:pointer">
                            <?php foreach(['pending','completed','failed','refunded'] as $s): ?>
                            <option value="<?=$s?>" <?=$p['status']===$s?'selected':''?>><?=ucfirst($s)?></option>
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
