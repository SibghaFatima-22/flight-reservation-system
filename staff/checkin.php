<?php
require_once '../config/db.php';
requireRole('staff');
$pageTitle = 'Passenger Check-In';
$success = $error = '';
$booking = null;

// Direct check-in from bookings page
$preloadId = (int)($_GET['booking_id'] ?? 0);

// Process check-in
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['do_checkin'])) {
    $bid = (int)$_POST['booking_id'];
    $bk  = $conn->query("SELECT b.*,f.departure_time FROM bookings b JOIN flights f ON b.flight_id=f.id WHERE b.id=$bid")->fetch_assoc();
    if(!$bk) {
        $error = 'Booking not found.';
    } elseif($bk['status']==='checked_in') {
        $error = 'Passenger is already checked in!';
    } elseif(!in_array($bk['status'],['confirmed','pending'])) {
        $error = 'Cannot check in — booking status is: '.$bk['status'];
    } else {
        $conn->query("UPDATE bookings SET status='checked_in' WHERE id=$bid");
        $success = 'Passenger checked in successfully! ✅';
        $booking  = null;
        $preloadId = 0;
    }
}

// Search booking
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['search_booking'])) {
    $ref = $conn->real_escape_string(trim($_POST['booking_ref'] ?? ''));
    if($ref) {
        $booking = $conn->query("
            SELECT b.*, u.name as pname, u.email, u.phone, u.passport_no,
                   f.flight_number, f.airline, f.origin, f.origin_code,
                   f.destination, f.dest_code, f.departure_time, f.arrival_time, f.aircraft
            FROM bookings b
            JOIN users u ON b.user_id=u.id
            JOIN flights f ON b.flight_id=f.id
            WHERE b.booking_ref='$ref'
        ")->fetch_assoc();
        if(!$booking) $error = 'No booking found with reference: <strong>'.$ref.'</strong>';
    }
}

// Preload booking if coming from bookings page
if($preloadId && !$booking) {
    $booking = $conn->query("
        SELECT b.*, u.name as pname, u.email, u.phone, u.passport_no,
               f.flight_number, f.airline, f.origin, f.origin_code,
               f.destination, f.dest_code, f.departure_time, f.arrival_time, f.aircraft
        FROM bookings b JOIN users u ON b.user_id=u.id JOIN flights f ON b.flight_id=f.id
        WHERE b.id=$preloadId
    ")->fetch_assoc();
}

// Today's check-in stats
$todayStats = $conn->query("SELECT COUNT(*) as c FROM bookings WHERE status='checked_in' AND DATE(updated_at)=CURDATE()")->fetch_assoc()['c'];

include '_head.php';
?>

<div class="pg-header">
    <h1><i class="bi bi-person-check me-2"></i>Passenger Check-In</h1>
    <p>Search by booking reference to check in a passenger</p>
</div>

<?php if($success): ?>
<div class="alert alert-success alert-dismissible fade show" style="border-radius:10px">
    <i class="bi bi-check-circle-fill me-2"></i><?= $success ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>
<?php if($error): ?>
<div class="alert alert-danger alert-dismissible fade show" style="border-radius:10px">
    <i class="bi bi-exclamation-circle me-2"></i><?= $error ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="row g-4">
    <!-- Search Panel -->
    <div class="col-lg-5">
        <div class="card2">
            <div class="card2-head"><h5><i class="bi bi-search me-2"></i>Find Booking</h5></div>
            <div class="card2-body">
                <form method="POST">
                    <input type="hidden" name="search_booking" value="1">
                    <label class="form-label2">Booking Reference</label>
                    <input type="text" name="booking_ref" class="form-control2"
                           placeholder="e.g. FR-A1B2C3D4"
                           value="<?= htmlspecialchars($booking['booking_ref'] ?? '') ?>"
                           style="font-size:1.1rem;letter-spacing:.05em;text-transform:uppercase"
                           oninput="this.value=this.value.toUpperCase()">
                    <button type="submit" class="btn-purple w-100 mt-3" style="justify-content:center;padding:.7rem">
                        <i class="bi bi-search me-2"></i>Search Booking
                    </button>
                </form>
            </div>
        </div>

        <!-- Today's summary -->
        <div class="card2">
            <div class="card2-head"><h5><i class="bi bi-bar-chart me-2"></i>Today's Summary</h5></div>
            <div class="card2-body">
                <div style="display:flex;align-items:center;gap:1rem;padding:.75rem;background:#d1fae5;border-radius:10px;margin-bottom:.75rem">
                    <div style="width:44px;height:44px;border-radius:10px;background:#10b981;color:#fff;display:flex;align-items:center;justify-content:center;font-size:1.25rem">
                        <i class="bi bi-person-check-fill"></i>
                    </div>
                    <div>
                        <div style="font-family:'Bebas Neue',sans-serif;font-size:1.8rem;color:#065f46;line-height:1"><?= $todayStats ?></div>
                        <div style="font-size:.72rem;text-transform:uppercase;letter-spacing:.08em;color:#065f46;font-weight:700">Checked In Today</div>
                    </div>
                </div>
                <a href="bookings.php?status=confirmed" class="btn-purple w-100" style="justify-content:center;font-size:.85rem">
                    <i class="bi bi-list-check me-1"></i> View Confirmed Bookings
                </a>
            </div>
        </div>
    </div>

    <!-- Booking Detail -->
    <div class="col-lg-7">
        <?php if($booking): ?>
        <div class="card2">
            <div class="card2-head">
                <h5><i class="bi bi-ticket-perforated me-2"></i>Booking Details</h5>
                <span class="badge2 b-<?= $booking['status'] ?>"><?= $booking['status'] ?></span>
            </div>
            <div class="card2-body">
                <!-- Flight info -->
                <div style="background:linear-gradient(135deg,#1e1b4b,#3730a3);border-radius:12px;padding:1.25rem;color:#fff;margin-bottom:1.25rem">
                    <div style="font-size:.7rem;color:rgba(255,255,255,.5);text-transform:uppercase;letter-spacing:.1em;margin-bottom:4px">
                        <?= htmlspecialchars($booking['flight_number']) ?> · <?= htmlspecialchars($booking['airline']) ?>
                    </div>
                    <div style="font-family:'Bebas Neue',sans-serif;font-size:2rem;letter-spacing:.05em">
                        <?= htmlspecialchars($booking['origin_code']) ?>
                        <span style="color:#a5b4fc;margin:0 .5rem;font-size:1.4rem"><i class="bi bi-arrow-right"></i></span>
                        <?= htmlspecialchars($booking['dest_code']) ?>
                    </div>
                    <div style="font-size:.82rem;color:rgba(255,255,255,.65)"><?= htmlspecialchars($booking['origin']) ?> → <?= htmlspecialchars($booking['destination']) ?></div>
                    <div style="display:flex;gap:1.5rem;margin-top:.6rem">
                        <div><div style="font-size:.65rem;color:rgba(255,255,255,.4);text-transform:uppercase">Departure</div>
                            <div style="font-size:.88rem;font-weight:600"><?= date('d M Y, H:i', strtotime($booking['departure_time'])) ?></div></div>
                        <div><div style="font-size:.65rem;color:rgba(255,255,255,.4);text-transform:uppercase">Aircraft</div>
                            <div style="font-size:.88rem;font-weight:600"><?= htmlspecialchars($booking['aircraft']) ?></div></div>
                    </div>
                </div>

                <!-- Passenger info -->
                <div class="row g-3 mb-3">
                    <?php $rows=[
                        ['Passenger Name', htmlspecialchars($booking['pname'])],
                        ['Email',          htmlspecialchars($booking['email'])],
                        ['Phone',          htmlspecialchars($booking['phone']??'—')],
                        ['Booking Ref',    $booking['booking_ref']],
                        ['Class',          ucfirst($booking['class'])],
                        ['Passengers',     $booking['passengers'].' person(s)'],
                        ['Total Amount',   '$'.number_format($booking['total_amount'],2)],
                        ['Booked On',      date('d M Y', strtotime($booking['booked_at']))],
                    ]; ?>
                    <?php foreach($rows as [$label,$val]): ?>
                    <div class="col-6">
                        <div style="font-size:.7rem;text-transform:uppercase;letter-spacing:.07em;color:#94a3b8;font-weight:700;margin-bottom:2px"><?= $label ?></div>
                        <div style="font-size:.9rem;font-weight:600;color:#0a1628"><?= $val ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Check-in action -->
                <?php if(in_array($booking['status'],['confirmed','pending'])): ?>
                <form method="POST">
                    <input type="hidden" name="do_checkin" value="1">
                    <input type="hidden" name="booking_id" value="<?= $booking['id'] ?>">
                    <button type="submit" class="btn-green w-100" style="justify-content:center;padding:.85rem;font-size:1rem">
                        <i class="bi bi-person-check-fill me-2"></i>
                        Confirm Check-In for <?= htmlspecialchars(explode(' ',$booking['pname'])[0]) ?>
                    </button>
                </form>
                <?php elseif($booking['status']==='checked_in'): ?>
                <div style="background:#d1fae5;border-radius:10px;padding:1rem;text-align:center;color:#065f46;font-weight:600">
                    <i class="bi bi-check-circle-fill me-2" style="font-size:1.1rem"></i>
                    Passenger is already checked in ✅
                </div>
                <?php else: ?>
                <div style="background:#fee2e2;border-radius:10px;padding:1rem;text-align:center;color:#991b1b;font-weight:600">
                    <i class="bi bi-x-circle me-2"></i>
                    Cannot check in — booking is <?= $booking['status'] ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php else: ?>
        <div style="background:#fff;border-radius:14px;border:1px solid #e2e8f0;padding:3rem;text-align:center">
            <i class="bi bi-person-check" style="font-size:3.5rem;color:#ede9fe;display:block;margin-bottom:1rem"></i>
            <h5 style="color:#475569;font-family:'Bebas Neue',sans-serif;font-size:1.4rem;letter-spacing:.05em">Ready to Check In</h5>
            <p style="color:#94a3b8;font-size:.9rem;max-width:300px;margin:.5rem auto 0">Enter a booking reference on the left to pull up passenger details</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include '_foot.php'; ?>
