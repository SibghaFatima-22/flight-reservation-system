<?php
require_once '../config/db.php';
$pageTitle = 'Search Flights';
if(isLoggedIn() && $_SESSION['role']==='admin') redirect('/flight_reservation/admin/dashboard.php');
if(isLoggedIn() && $_SESSION['role']==='staff') redirect('/flight_reservation/staff/dashboard.php');

$origin      = $conn->real_escape_string(trim($_GET['origin']      ?? ''));
$destination = $conn->real_escape_string(trim($_GET['destination'] ?? ''));
$date        = $conn->real_escape_string($_GET['date']             ?? '');
$class       = $conn->real_escape_string($_GET['class']            ?? '');
$passengers  = max(1,(int)($_GET['passengers']                     ?? 1));
$searched    = isset($_GET['origin']) || isset($_GET['destination']);

$where = "WHERE f.status='scheduled' AND f.departure_time > NOW()";
if($origin)      $where .= " AND (f.origin LIKE '%$origin%' OR f.origin_code LIKE '%$origin%')";
if($destination) $where .= " AND (f.destination LIKE '%$destination%' OR f.dest_code LIKE '%$destination%')";
if($date)        $where .= " AND DATE(f.departure_time)='$date'";
if($class==='economy')  $where .= " AND f.economy_seats >= $passengers";
if($class==='business') $where .= " AND f.business_seats >= $passengers";

$flights = $searched ? $conn->query("
    SELECT f.*,
      (f.economy_seats  - COALESCE((SELECT COUNT(*) FROM booking_seats bs JOIN seats s ON bs.seat_id=s.id WHERE s.flight_id=f.id AND s.class='economy'),0))  as avail_eco,
      (f.business_seats - COALESCE((SELECT COUNT(*) FROM booking_seats bs JOIN seats s ON bs.seat_id=s.id WHERE s.flight_id=f.id AND s.class='business'),0)) as avail_biz
    FROM flights f $where ORDER BY f.departure_time ASC
")->fetch_all(MYSQLI_ASSOC) : [];

// If not logged in use public layout, else passenger layout
if(isLoggedIn()) include '_head.php';
else {
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Search Flights — SkyWave</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'DM Sans',sans-serif;background:#f1f5f9}
.topbar{background:linear-gradient(135deg,#0a1628,#0f2044);padding:.7rem 1.5rem;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:200;box-shadow:0 2px 16px rgba(0,0,0,.3)}
.topbar-brand{font-family:'Bebas Neue',sans-serif;font-size:1.6rem;color:#fff;letter-spacing:.1em;display:flex;align-items:center;gap:8px;text-decoration:none}
.topbar-brand i{color:#f59e0b}
.content{padding:1.75rem}
.btn-sky{background:#1e6fff;color:#fff;border:none;border-radius:8px;padding:.6rem 1.4rem;font-weight:600;font-size:.9rem;cursor:pointer;transition:all .2s;display:inline-flex;align-items:center;gap:6px;text-decoration:none}
.btn-sky:hover{background:#1558d4;color:#fff}
.route-big{font-family:'Bebas Neue',sans-serif;font-size:1.7rem;color:#0a1628;letter-spacing:.05em}
.route-arrow{color:#1e6fff;margin:0 .4rem;font-size:1.2rem}
.flight-item{background:#fff;border:1.5px solid #e2e8f0;border-radius:14px;padding:1.25rem 1.5rem;margin-bottom:.85rem;transition:all .2s}
.flight-item:hover{border-color:#1e6fff;box-shadow:0 4px 20px rgba(30,111,255,.12);transform:translateY(-2px)}
.badge2{display:inline-block;padding:3px 9px;border-radius:50px;font-size:.68rem;font-weight:700;text-transform:uppercase}
.b-scheduled{background:#dbeafe;color:#1d4ed8}
.form-label2{font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#64748b;margin-bottom:4px;display:block}
</style>
</head>
<body>
<div class="topbar">
    <a href="/flight_reservation/index.php" class="topbar-brand"><i class="bi bi-airplane-fill"></i> SkyWave</a>
    <div style="display:flex;gap:.6rem">
        <a href="/flight_reservation/auth/login.php" class="btn btn-outline-light btn-sm">Login</a>
        <a href="/flight_reservation/auth/register.php" style="background:#f59e0b;color:#0a1628;border:none;padding:.35rem .85rem;border-radius:6px;font-size:.85rem;font-weight:600;text-decoration:none">Register</a>
    </div>
</div>
<div class="content">
<?php } ?>

<?php if(!isLoggedIn()): ?>
<div style="max-width:900px;margin:0 auto">
<?php endif; ?>

<!-- Search Form -->
<div style="background:linear-gradient(135deg,#0a1628,#1a3060);border-radius:16px;padding:1.75rem 2rem;margin-bottom:1.5rem;color:#fff">
    <h2 style="font-family:'Bebas Neue',sans-serif;font-size:1.8rem;letter-spacing:.05em;margin-bottom:1.25rem">
        <i class="bi bi-search me-2" style="color:#f59e0b"></i>Find Your Flight
    </h2>
    <form method="GET" action="search_flights.php">
        <div class="row g-2 align-items-end">
            <div class="col-md-2">
                <label class="form-label2" style="color:rgba(255,255,255,.6)">From</label>
                <input type="text" name="origin" class="form-control"
                       style="border-radius:8px;border:none;font-family:'DM Sans',sans-serif"
                       placeholder="City / Code" value="<?= htmlspecialchars($origin) ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label2" style="color:rgba(255,255,255,.6)">To</label>
                <input type="text" name="destination" class="form-control"
                       style="border-radius:8px;border:none;font-family:'DM Sans',sans-serif"
                       placeholder="City / Code" value="<?= htmlspecialchars($destination) ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label2" style="color:rgba(255,255,255,.6)">Date</label>
                <input type="date" name="date" class="form-control"
                       style="border-radius:8px;border:none;font-family:'DM Sans',sans-serif"
                       min="<?= date('Y-m-d') ?>" value="<?= htmlspecialchars($date) ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label2" style="color:rgba(255,255,255,.6)">Class</label>
                <select name="class" class="form-select" style="border-radius:8px;border:none;font-family:'DM Sans',sans-serif">
                    <option value="" <?= !$class?'selected':'' ?>>Any Class</option>
                    <option value="economy"  <?= $class==='economy' ?'selected':'' ?>>Economy</option>
                    <option value="business" <?= $class==='business'?'selected':'' ?>>Business</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label2" style="color:rgba(255,255,255,.6)">Passengers</label>
                <select name="passengers" class="form-select" style="border-radius:8px;border:none;font-family:'DM Sans',sans-serif">
                    <?php for($i=1;$i<=9;$i++): ?>
                    <option value="<?=$i?>" <?=$passengers==$i?'selected':''?>><?=$i?> Passenger<?=$i>1?'s':''?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn-sky w-100" style="padding:.65rem 1rem;justify-content:center">
                    <i class="bi bi-search"></i> Search
                </button>
            </div>
        </div>
    </form>
</div>

<!-- Results -->
<?php if($searched): ?>
<div style="margin-bottom:1rem;display:flex;align-items:center;justify-content:space-between">
    <div>
        <span style="font-weight:700;font-size:1rem;color:#0a1628"><?= count($flights) ?> flight<?= count($flights)!=1?'s':'' ?> found</span>
        <?php if($origin||$destination): ?>
        <span style="color:#94a3b8;font-size:.85rem;margin-left:.5rem">
            <?= $origin?htmlspecialchars(strtoupper($origin)):'Any' ?> → <?= $destination?htmlspecialchars(strtoupper($destination)):'Any' ?>
            <?= $date?' · '.date('d M Y',strtotime($date)):'' ?>
        </span>
        <?php endif; ?>
    </div>
    <a href="search_flights.php" style="color:#1e6fff;font-size:.85rem;text-decoration:none">Clear search</a>
</div>

<?php if(empty($flights)): ?>
<div style="background:#fff;border-radius:14px;padding:3rem;text-align:center;border:1px solid #e2e8f0">
    <i class="bi bi-airplane" style="font-size:3rem;color:#e2e8f0;display:block;margin-bottom:1rem"></i>
    <h5 style="color:#475569">No flights found</h5>
    <p style="color:#94a3b8;font-size:.9rem">Try different dates or destinations</p>
    <a href="search_flights.php" class="btn-sky" style="margin-top:.75rem;font-size:.85rem">Clear Filters</a>
</div>
<?php else: ?>
<?php foreach($flights as $f): ?>
<div class="flight-item">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:1rem">
        <div>
            <div style="font-size:.72rem;color:#94a3b8;font-weight:700;text-transform:uppercase;letter-spacing:.08em;margin-bottom:4px">
                <?= htmlspecialchars($f['flight_number']) ?> &nbsp;·&nbsp; <?= htmlspecialchars($f['airline']) ?> &nbsp;·&nbsp; <?= htmlspecialchars($f['aircraft']) ?>
            </div>
            <div class="route-big">
                <?= htmlspecialchars($f['origin_code']) ?>
                <span class="route-arrow"><i class="bi bi-arrow-right"></i></span>
                <?= htmlspecialchars($f['dest_code']) ?>
            </div>
            <div style="font-size:.82rem;color:#64748b"><?= htmlspecialchars($f['origin']) ?> → <?= htmlspecialchars($f['destination']) ?></div>
            <div style="display:flex;gap:1.25rem;margin-top:.5rem">
                <span style="font-size:.8rem;color:#64748b"><i class="bi bi-calendar3 me-1"></i><?= date('d M Y', strtotime($f['departure_time'])) ?></span>
                <span style="font-size:.8rem;color:#64748b"><i class="bi bi-clock me-1"></i><?= date('H:i', strtotime($f['departure_time'])) ?> → <?= date('H:i', strtotime($f['arrival_time'])) ?></span>
            </div>
        </div>
        <div style="text-align:right">
            <!-- Economy -->
            <div style="background:#e8f1ff;border-radius:10px;padding:.6rem 1rem;margin-bottom:.5rem;min-width:140px">
                <div style="font-size:.7rem;color:#1558d4;font-weight:700;text-transform:uppercase;letter-spacing:.06em">Economy</div>
                <div style="font-family:'Bebas Neue',sans-serif;font-size:1.5rem;color:#0a1628;letter-spacing:.03em">$<?= number_format($f['economy_price'],0) ?></div>
                <div style="font-size:.72rem;color:#64748b"><?= max(0,$f['avail_eco']) ?> seats left</div>
                <?php if(isLoggedIn()): ?>
                <a href="book_flight.php?flight_id=<?=$f['id']?>&class=economy&passengers=<?=$passengers?>"
                   style="display:block;margin-top:.4rem;background:#1e6fff;color:#fff;text-decoration:none;padding:.35rem;border-radius:6px;font-size:.78rem;font-weight:600;text-align:center">
                   Book Economy
                </a>
                <?php else: ?>
                <a href="/flight_reservation/auth/login.php"
                   style="display:block;margin-top:.4rem;background:#1e6fff;color:#fff;text-decoration:none;padding:.35rem;border-radius:6px;font-size:.78rem;font-weight:600;text-align:center">
                   Login to Book
                </a>
                <?php endif; ?>
            </div>
            <!-- Business -->
            <div style="background:#fef3c7;border-radius:10px;padding:.6rem 1rem;min-width:140px">
                <div style="font-size:.7rem;color:#92400e;font-weight:700;text-transform:uppercase;letter-spacing:.06em">Business</div>
                <div style="font-family:'Bebas Neue',sans-serif;font-size:1.5rem;color:#0a1628;letter-spacing:.03em">$<?= number_format($f['business_price'],0) ?></div>
                <div style="font-size:.72rem;color:#64748b"><?= max(0,$f['avail_biz']) ?> seats left</div>
                <?php if(isLoggedIn()): ?>
                <a href="book_flight.php?flight_id=<?=$f['id']?>&class=business&passengers=<?=$passengers?>"
                   style="display:block;margin-top:.4rem;background:#f59e0b;color:#0a1628;text-decoration:none;padding:.35rem;border-radius:6px;font-size:.78rem;font-weight:600;text-align:center">
                   Book Business
                </a>
                <?php else: ?>
                <a href="/flight_reservation/auth/login.php"
                   style="display:block;margin-top:.4rem;background:#f59e0b;color:#0a1628;text-decoration:none;padding:.35rem;border-radius:6px;font-size:.78rem;font-weight:600;text-align:center">
                   Login to Book
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>
<?php endif; ?>
<?php else: ?>
<!-- No search yet -->
<div style="background:#fff;border-radius:14px;padding:3rem;text-align:center;border:1px solid #e2e8f0">
    <i class="bi bi-airplane-fill" style="font-size:3.5rem;color:#1e6fff;opacity:.2;display:block;margin-bottom:1rem"></i>
    <h5 style="color:#475569;font-family:'Bebas Neue',sans-serif;font-size:1.4rem;letter-spacing:.05em">Ready to explore?</h5>
    <p style="color:#94a3b8;font-size:.9rem">Enter your origin, destination and date above to find available flights.</p>
</div>
<?php endif; ?>

<?php if(!isLoggedIn()): ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
<?php else: include '_foot.php'; endif; ?>
