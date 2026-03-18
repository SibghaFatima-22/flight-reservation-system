<?php
require_once '../config/db.php';
requireRole('admin');
$pageTitle = 'Flights';
$action = $_GET['action'] ?? 'list';
$editId = (int)($_GET['id'] ?? 0);
$success = $error = '';

// DELETE
if ($action === 'delete' && $editId) {
    $active = $conn->query("SELECT COUNT(*) as c FROM bookings WHERE flight_id=$editId AND status NOT IN ('cancelled')")->fetch_assoc()['c'];
    if ($active > 0) { $error = 'Cannot delete — flight has active bookings.'; $action='list'; }
    else { $conn->query("DELETE FROM flights WHERE id=$editId"); $success='Flight deleted.'; $action='list'; }
}

// SAVE
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['save_flight'])) {
    $d = $_POST;
    $id = (int)($d['flight_id'] ?? 0);
    if (empty($d['flight_number'])||empty($d['origin'])||empty($d['destination'])||empty($d['departure_time'])||empty($d['arrival_time'])) {
        $error='Please fill all required fields.'; $action=$id?'edit':'add';
    } else {
        $fn=$conn->real_escape_string($d['flight_number']); $al=$conn->real_escape_string($d['airline']);
        $or=$conn->real_escape_string($d['origin']); $orc=strtoupper($conn->real_escape_string($d['origin_code']));
        $ds=$conn->real_escape_string($d['destination']); $dsc=strtoupper($conn->real_escape_string($d['dest_code']));
        $dep=$conn->real_escape_string($d['departure_time']); $arr=$conn->real_escape_string($d['arrival_time']);
        $ac=$conn->real_escape_string($d['aircraft']); $ts=(int)$d['total_seats'];
        $es=(int)$d['economy_seats']; $bs=(int)$d['business_seats'];
        $ep=(float)$d['economy_price']; $bp=(float)$d['business_price'];
        $st=$conn->real_escape_string($d['status']);
        if ($id) {
            $conn->query("UPDATE flights SET flight_number='$fn',airline='$al',origin='$or',origin_code='$orc',destination='$ds',dest_code='$dsc',departure_time='$dep',arrival_time='$arr',aircraft='$ac',total_seats=$ts,economy_seats=$es,business_seats=$bs,economy_price=$ep,business_price=$bp,status='$st' WHERE id=$id");
            $success='Flight updated!';
        } else {
            $conn->query("INSERT INTO flights (flight_number,airline,origin,origin_code,destination,dest_code,departure_time,arrival_time,aircraft,total_seats,economy_seats,business_seats,economy_price,business_price,status) VALUES ('$fn','$al','$or','$orc','$ds','$dsc','$dep','$arr','$ac',$ts,$es,$bs,$ep,$bp,'$st')");
            $success='Flight added!';
        }
        $action='list';
    }
}

$editFlight = null;
if ($action==='edit' && $editId) { $editFlight=$conn->query("SELECT * FROM flights WHERE id=$editId")->fetch_assoc(); if(!$editFlight) $action='list'; }

$search = $conn->real_escape_string($_GET['search'] ?? '');
$where  = $search ? "WHERE flight_number LIKE '%$search%' OR origin LIKE '%$search%' OR destination LIKE '%$search%' OR airline LIKE '%$search%'" : '';
$flights = $conn->query("SELECT f.*,COUNT(b.id) as bcount FROM flights f LEFT JOIN bookings b ON f.id=b.flight_id AND b.status!='cancelled' $where GROUP BY f.id ORDER BY f.departure_time ASC")->fetch_all(MYSQLI_ASSOC);
include '_head.php';
?>

<!-- Page Header -->
<div class="pg-header">
    <div style="display:flex;align-items:center;justify-content:space-between">
        <div>
            <h1><i class="bi bi-airplane me-2"></i><?= $action==='add'?'Add Flight':($action==='edit'?'Edit Flight':'Manage Flights') ?></h1>
            <p><?= $action==='list' ? count($flights).' flights in the system' : 'Fill in the details below' ?></p>
        </div>
        <?php if($action==='list'): ?>
        <a href="?action=add" class="btn-primary2"><i class="bi bi-plus-lg"></i> Add Flight</a>
        <?php else: ?>
        <a href="flights.php" class="btn-secondary2"><i class="bi bi-arrow-left"></i> Back</a>
        <?php endif; ?>
    </div>
</div>

<?php if($success): ?><div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle me-2"></i><?=$success?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
<?php if($error):   ?><div class="alert alert-danger  alert-dismissible fade show"><i class="bi bi-exclamation-circle me-2"></i><?=$error?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>

<?php if($action==='list'): ?>
<!-- Search -->
<div class="search-bar">
    <i class="bi bi-search" style="color:#94a3b8"></i>
    <form method="GET" style="display:flex;gap:.6rem;flex:1;margin:0">
        <input type="text" name="search" placeholder="Search flight number, origin, destination, airline..." value="<?=htmlspecialchars($search)?>">
        <button type="submit" class="btn-primary2" style="padding:.55rem 1.1rem"><i class="bi bi-search"></i></button>
        <?php if($search): ?><a href="flights.php" class="btn-secondary2">Clear</a><?php endif; ?>
    </form>
</div>

<!-- Table -->
<div class="card2">
    <div class="card2-head">
        <h5><i class="bi bi-table me-2"></i>All Flights</h5>
        <span style="color:rgba(255,255,255,.55);font-size:.8rem"><?=count($flights)?> records</span>
    </div>
    <div style="overflow-x:auto">
        <table class="tbl">
            <thead><tr>
                <th>#</th><th>Flight</th><th>Route</th><th>Departure</th><th>Arrival</th>
                <th>Economy</th><th>Business</th><th>Bookings</th><th>Status</th><th>Actions</th>
            </tr></thead>
            <tbody>
            <?php if(empty($flights)): ?>
                <tr><td colspan="10"><div class="empty-state"><i class="bi bi-airplane"></i>No flights found. <a href="?action=add">Add one now</a></div></td></tr>
            <?php else: ?>
            <?php foreach($flights as $i=>$f): ?>
            <tr>
                <td style="color:#94a3b8;font-size:.8rem"><?=$i+1?></td>
                <td>
                    <div style="font-weight:700;color:#0a1628"><?=htmlspecialchars($f['flight_number'])?></div>
                    <div style="font-size:.73rem;color:#94a3b8"><?=htmlspecialchars($f['airline'])?></div>
                </td>
                <td>
                    <div style="font-weight:600;font-size:.88rem">
                        <span style="color:#1e6fff"><?=htmlspecialchars($f['origin_code'])?></span>
                        <i class="bi bi-arrow-right" style="color:#94a3b8;font-size:.75rem;margin:0 4px"></i>
                        <span style="color:#1e6fff"><?=htmlspecialchars($f['dest_code'])?></span>
                    </div>
                    <div style="font-size:.72rem;color:#94a3b8"><?=htmlspecialchars($f['origin'])?> → <?=htmlspecialchars($f['destination'])?></div>
                </td>
                <td style="font-size:.83rem">
                    <div style="font-weight:600"><?=date('d M Y',strtotime($f['departure_time']))?></div>
                    <div style="color:#94a3b8"><?=date('H:i',strtotime($f['departure_time']))?></div>
                </td>
                <td style="font-size:.83rem">
                    <div style="font-weight:600"><?=date('d M Y',strtotime($f['arrival_time']))?></div>
                    <div style="color:#94a3b8"><?=date('H:i',strtotime($f['arrival_time']))?></div>
                </td>
                <td>
                    <div style="font-weight:700;color:#1e6fff">$<?=number_format($f['economy_price'],0)?></div>
                    <div style="font-size:.72rem;color:#94a3b8"><?=$f['economy_seats']?> seats</div>
                </td>
                <td>
                    <div style="font-weight:700;color:#f59e0b">$<?=number_format($f['business_price'],0)?></div>
                    <div style="font-size:.72rem;color:#94a3b8"><?=$f['business_seats']?> seats</div>
                </td>
                <td><span style="font-weight:700;color:#0a1628;font-size:.95rem"><?=$f['bcount']?></span></td>
                <td><span class="badge2 b-<?=$f['status']?>"><?=$f['status']?></span></td>
                <td>
                    <div style="display:flex;gap:4px">
                        <a href="?action=edit&id=<?=$f['id']?>" class="btn-icon btn-edit" title="Edit"><i class="bi bi-pencil"></i></a>
                        <a href="?action=delete&id=<?=$f['id']?>" class="btn-icon btn-del" title="Delete"
                           data-confirm="Delete flight <?=htmlspecialchars($f['flight_number'])?>?"><i class="bi bi-trash"></i></a>
                    </div>
                </td>
            </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php else: // ADD / EDIT FORM ?>
<div class="card2">
    <div class="card2-head">
        <h5><i class="bi bi-<?=$action==='edit'?'pencil':'plus-circle'?> me-2"></i>
            <?=$action==='edit'?'Edit: '.htmlspecialchars($editFlight['flight_number']??''):'New Flight'?>
        </h5>
    </div>
    <div class="card2-body">
        <form method="POST" action="flights.php">
            <input type="hidden" name="save_flight" value="1">
            <?php if($action==='edit'): ?><input type="hidden" name="flight_id" value="<?=$editId?>">
            <?php endif; ?>
            <?php $f=$editFlight??[]; ?>
            <div class="row g-3">
                <div class="col-md-3"><label class="form-label2">Flight Number *</label>
                    <input type="text" name="flight_number" class="form-control2" placeholder="FR-101" value="<?=htmlspecialchars($f['flight_number']??'')?>" required></div>
                <div class="col-md-5"><label class="form-label2">Airline Name *</label>
                    <input type="text" name="airline" class="form-control2" placeholder="SkyWave Airlines" value="<?=htmlspecialchars($f['airline']??'')?>" required></div>
                <div class="col-md-4"><label class="form-label2">Aircraft Type</label>
                    <input type="text" name="aircraft" class="form-control2" placeholder="Boeing 737" value="<?=htmlspecialchars($f['aircraft']??'')?>"></div>
                <div class="col-md-4"><label class="form-label2">Origin City *</label>
                    <input type="text" name="origin" class="form-control2" placeholder="New York" value="<?=htmlspecialchars($f['origin']??'')?>" required></div>
                <div class="col-md-2"><label class="form-label2">IATA Code *</label>
                    <input type="text" name="origin_code" class="form-control2" placeholder="JFK" maxlength="5" value="<?=htmlspecialchars($f['origin_code']??'')?>" required></div>
                <div class="col-md-4"><label class="form-label2">Destination City *</label>
                    <input type="text" name="destination" class="form-control2" placeholder="London" value="<?=htmlspecialchars($f['destination']??'')?>" required></div>
                <div class="col-md-2"><label class="form-label2">IATA Code *</label>
                    <input type="text" name="dest_code" class="form-control2" placeholder="LHR" maxlength="5" value="<?=htmlspecialchars($f['dest_code']??'')?>" required></div>
                <div class="col-md-3"><label class="form-label2">Departure *</label>
                    <input type="datetime-local" name="departure_time" class="form-control2" value="<?=isset($f['departure_time'])?date('Y-m-d\TH:i',strtotime($f['departure_time'])):''?>" required></div>
                <div class="col-md-3"><label class="form-label2">Arrival *</label>
                    <input type="datetime-local" name="arrival_time" class="form-control2" value="<?=isset($f['arrival_time'])?date('Y-m-d\TH:i',strtotime($f['arrival_time'])):''?>" required></div>
                <div class="col-md-3"><label class="form-label2">Status</label>
                    <select name="status" class="form-select2">
                        <?php foreach(['scheduled','boarding','departed','arrived','cancelled','delayed'] as $s): ?>
                        <option value="<?=$s?>" <?=($f['status']??'scheduled')===$s?'selected':''?>><?=ucfirst($s)?></option>
                        <?php endforeach; ?>
                    </select></div>
                <div class="col-md-3"><label class="form-label2">Total Seats</label>
                    <input type="number" name="total_seats" class="form-control2" min="1" value="<?=$f['total_seats']??150?>"></div>
                <div class="col-md-3"><label class="form-label2">Economy Seats</label>
                    <input type="number" name="economy_seats" class="form-control2" min="0" value="<?=$f['economy_seats']??120?>"></div>
                <div class="col-md-3"><label class="form-label2">Economy Price ($) *</label>
                    <input type="number" name="economy_price" class="form-control2" min="0" step="0.01" value="<?=$f['economy_price']??''?>" required></div>
                <div class="col-md-3"><label class="form-label2">Business Seats</label>
                    <input type="number" name="business_seats" class="form-control2" min="0" value="<?=$f['business_seats']??30?>"></div>
                <div class="col-md-3"><label class="form-label2">Business Price ($) *</label>
                    <input type="number" name="business_price" class="form-control2" min="0" step="0.01" value="<?=$f['business_price']??''?>" required></div>
            </div>
            <div style="display:flex;gap:.75rem;margin-top:1.5rem">
                <button type="submit" class="btn-primary2"><i class="bi bi-check-lg"></i> <?=$action==='edit'?'Update Flight':'Add Flight'?></button>
                <a href="flights.php" class="btn-secondary2">Cancel</a>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>
<?php include '_foot.php'; ?>
