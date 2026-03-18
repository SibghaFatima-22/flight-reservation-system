<?php
require_once '../config/db.php';
requireRole('passenger');
$pageTitle = 'Book Flight';
$uid = $_SESSION['user_id'];

$flightId   = (int)($_GET['flight_id'] ?? 0);
$class      = in_array($_GET['class']??'', ['economy','business']) ? $_GET['class'] : 'economy';
$passengers = max(1, min(9, (int)($_GET['passengers'] ?? 1)));
$success = $error = '';

if(!$flightId) redirect('/flight_reservation/passenger/search_flights.php');

$flight = $conn->query("SELECT * FROM flights WHERE id=$flightId AND status='scheduled'")->fetch_assoc();
if(!$flight) { $error = 'Flight not found or no longer available.'; }

$price       = $class==='economy' ? $flight['economy_price'] : $flight['business_price'];
$totalAmount = $price * $passengers;

// PROCESS BOOKING
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['confirm_booking']) && $flight) {
    $method  = $conn->real_escape_string($_POST['payment_method'] ?? 'credit_card');
    $bookRef = generateBookingRef();

    // Insert booking
    $conn->query("INSERT INTO bookings (user_id,flight_id,booking_ref,class,passengers,total_amount,status)
                  VALUES ($uid,$flightId,'$bookRef','$class',$passengers,$totalAmount,'confirmed')");
    $bookingId = $conn->insert_id;

    // Insert payment
    $conn->query("INSERT INTO payments (booking_id,amount,method,status,paid_at)
                  VALUES ($bookingId,$totalAmount,'$method','completed',NOW())");

    // Insert passengers
    for($i=1; $i<=$passengers; $i++) {
        $pname = $conn->real_escape_string($_POST["pax_name_$i"] ?? "Passenger $i");
        $ppas  = $conn->real_escape_string($_POST["pax_passport_$i"] ?? '');
        $conn->query("INSERT INTO passengers (booking_id,name,passport_no) VALUES ($bookingId,'$pname','$ppas')");
    }

    $_SESSION['booking_success'] = $bookRef;
    redirect('/flight_reservation/passenger/my_bookings.php');
}

include '_head.php';
?>

<div class="pg-header">
    <div style="display:flex;justify-content:space-between;align-items:center">
        <div>
            <h1><i class="bi bi-ticket-perforated me-2"></i>Book Your Flight</h1>
            <p>Complete your booking details below</p>
        </div>
        <a href="search_flights.php" class="btn-gray"><i class="bi bi-arrow-left"></i> Back</a>
    </div>
</div>

<?php if($error): ?>
<div class="alert alert-danger"><i class="bi bi-exclamation-circle me-2"></i><?= $error ?></div>
<?php endif; ?>

<?php if($flight): ?>
<div class="row g-4">
    <!-- Left: Form -->
    <div class="col-lg-7">
        <form method="POST">
            <input type="hidden" name="confirm_booking" value="1">

            <!-- Passenger Details -->
            <div class="card2 mb-3">
                <div class="card2-head">
                    <h5><i class="bi bi-people me-2"></i>Passenger Details</h5>
                </div>
                <div class="card2-body">
                    <?php for($i=1; $i<=$passengers; $i++): ?>
                    <div style="<?= $i>1?'border-top:1px solid #f1f5f9;margin-top:1.25rem;padding-top:1.25rem':'' ?>">
                        <div style="font-size:.8rem;font-weight:700;color:#1e6fff;text-transform:uppercase;letter-spacing:.07em;margin-bottom:.75rem">
                            <i class="bi bi-person-circle me-1"></i> Passenger <?= $i ?>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="form-label2">Full Name *</label>
                                <input type="text" name="pax_name_<?= $i ?>" class="form-control2"
                                       placeholder="As on passport"
                                       value="<?= $i===1?htmlspecialchars($_SESSION['name']):'' ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label2">Passport No.</label>
                                <input type="text" name="pax_passport_<?= $i ?>" class="form-control2" placeholder="Optional">
                            </div>
                        </div>
                    </div>
                    <?php endfor; ?>
                </div>
            </div>

            <!-- Payment -->
            <div class="card2">
                <div class="card2-head">
                    <h5><i class="bi bi-credit-card me-2"></i>Payment Method</h5>
                </div>
                <div class="card2-body">
                    <div class="row g-2">
                        <?php $methods = ['credit_card'=>'Credit Card','debit_card'=>'Debit Card','bank_transfer'=>'Bank Transfer','online_wallet'=>'Online Wallet']; ?>
                        <?php foreach($methods as $val=>$label): ?>
                        <div class="col-6">
                            <label style="display:flex;align-items:center;gap:.6rem;padding:.75rem 1rem;border:1.5px solid #e2e8f0;border-radius:10px;cursor:pointer;transition:all .2s"
                                   onmouseover="this.style.borderColor='#1e6fff'" onmouseout="if(!this.querySelector('input').checked)this.style.borderColor='#e2e8f0'">
                                <input type="radio" name="payment_method" value="<?= $val ?>" <?= $val==='credit_card'?'checked':'' ?>
                                       onchange="document.querySelectorAll('.pm-label').forEach(l=>{l.style.borderColor='#e2e8f0';l.style.background='#fff'}); this.closest('label').style.borderColor='#1e6fff'; this.closest('label').style.background='#e8f1ff'">
                                <span style="font-size:.875rem;font-weight:500"><?= $label ?></span>
                            </label>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="row g-3 mt-2">
                        <div class="col-md-8">
                            <label class="form-label2">Card Number</label>
                            <input type="text" class="form-control2" placeholder="1234 5678 9012 3456" maxlength="19"
                                   oninput="this.value=this.value.replace(/\D/g,'').replace(/(.{4})/g,'$1 ').trim()">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label2">Expiry</label>
                            <input type="text" class="form-control2" placeholder="MM/YY" maxlength="5">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label2">CVV</label>
                            <input type="password" class="form-control2" placeholder="•••" maxlength="4">
                        </div>
                    </div>
                    <div style="background:#d1fae5;border-radius:8px;padding:.65rem 1rem;margin-top:1rem;font-size:.82rem;color:#065f46">
                        <i class="bi bi-shield-check me-2"></i>This is a demo project — no real payment is processed.
                    </div>
                </div>
            </div>

            <button type="submit" class="btn-sky w-100 mt-3" style="justify-content:center;padding:.8rem;font-size:1rem">
                <i class="bi bi-check-circle me-2"></i>Confirm Booking — $<?= number_format($totalAmount,2) ?>
            </button>
        </form>
    </div>

    <!-- Right: Summary -->
    <div class="col-lg-5">
        <div class="card2" style="position:sticky;top:70px">
            <div class="card2-head">
                <h5><i class="bi bi-receipt me-2"></i>Booking Summary</h5>
            </div>
            <div class="card2-body">
                <!-- Route -->
                <div style="text-align:center;padding:1rem 0;border-bottom:1px solid #f1f5f9;margin-bottom:1rem">
                    <div style="font-size:.72rem;color:#94a3b8;text-transform:uppercase;letter-spacing:.08em;margin-bottom:4px">
                        <?= htmlspecialchars($flight['flight_number']) ?> · <?= htmlspecialchars($flight['airline']) ?>
                    </div>
                    <div style="font-family:'Bebas Neue',sans-serif;font-size:2rem;color:#0a1628;letter-spacing:.05em">
                        <?= htmlspecialchars($flight['origin_code']) ?>
                        <span style="color:#1e6fff;font-size:1.4rem;margin:0 .5rem"><i class="bi bi-arrow-right"></i></span>
                        <?= htmlspecialchars($flight['dest_code']) ?>
                    </div>
                    <div style="font-size:.82rem;color:#64748b"><?= htmlspecialchars($flight['origin']) ?> → <?= htmlspecialchars($flight['destination']) ?></div>
                </div>

                <!-- Details -->
                <?php $rows = [
                    ['<i class="bi bi-calendar3"></i> Date',     date('d M Y', strtotime($flight['departure_time']))],
                    ['<i class="bi bi-clock"></i> Departure',    date('H:i', strtotime($flight['departure_time']))],
                    ['<i class="bi bi-clock-history"></i> Arrival',    date('H:i', strtotime($flight['arrival_time']))],
                    ['<i class="bi bi-airplane"></i> Aircraft',  htmlspecialchars($flight['aircraft'])],
                    ['<i class="bi bi-star"></i> Class',         ucfirst($class)],
                    ['<i class="bi bi-people"></i> Passengers',  $passengers],
                ]; ?>
                <?php foreach($rows as [$label,$val]): ?>
                <div style="display:flex;justify-content:space-between;padding:.45rem 0;border-bottom:1px solid #f8fafc;font-size:.875rem">
                    <span style="color:#94a3b8"><?= $label ?></span>
                    <span style="font-weight:600;color:#0a1628"><?= $val ?></span>
                </div>
                <?php endforeach; ?>

                <!-- Pricing -->
                <div style="margin-top:1rem;padding-top:.75rem;border-top:2px solid #e2e8f0">
                    <div style="display:flex;justify-content:space-between;font-size:.875rem;margin-bottom:.35rem">
                        <span style="color:#64748b">$<?= number_format($price,2) ?> × <?= $passengers ?> pax</span>
                        <span>$<?= number_format($price*$passengers,2) ?></span>
                    </div>
                    <div style="display:flex;justify-content:space-between;font-size:.875rem;margin-bottom:.35rem">
                        <span style="color:#64748b">Taxes & fees</span>
                        <span style="color:#10b981">Included</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;font-size:1.1rem;font-weight:700;color:#0a1628;padding-top:.5rem;border-top:2px solid #0a1628;margin-top:.5rem">
                        <span>Total</span>
                        <span style="color:#1e6fff">$<?= number_format($totalAmount,2) ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>
<?php include '_foot.php'; ?>
