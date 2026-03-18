<?php
require_once '../config/db.php';
requireRole('admin');

$totalFlights  = $conn->query("SELECT COUNT(*) as c FROM flights")->fetch_assoc()['c'];
$totalBookings = $conn->query("SELECT COUNT(*) as c FROM bookings")->fetch_assoc()['c'];
$totalUsers    = $conn->query("SELECT COUNT(*) as c FROM users WHERE role='passenger'")->fetch_assoc()['c'];
$totalRevenue  = $conn->query("SELECT COALESCE(SUM(amount),0) as c FROM payments WHERE status='completed'")->fetch_assoc()['c'];
$pendingBook   = $conn->query("SELECT COUNT(*) as c FROM bookings WHERE status='pending'")->fetch_assoc()['c'];
$todayBook     = $conn->query("SELECT COUNT(*) as c FROM bookings WHERE DATE(booked_at)=CURDATE()")->fetch_assoc()['c'];

$recentBookings = $conn->query("
    SELECT b.*, u.name as pname, f.flight_number, f.origin, f.destination
    FROM bookings b
    JOIN users u ON b.user_id=u.id
    JOIN flights f ON b.flight_id=f.id
    ORDER BY b.booked_at DESC LIMIT 7
")->fetch_all(MYSQLI_ASSOC);

$upcomingFlights = $conn->query("
    SELECT f.*, COUNT(b.id) as bcount
    FROM flights f
    LEFT JOIN bookings b ON f.id=b.flight_id AND b.status!='cancelled'
    WHERE f.departure_time > NOW()
    GROUP BY f.id ORDER BY f.departure_time ASC LIMIT 5
")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard — SkyWave Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'DM Sans',sans-serif;background:#f1f5f9;min-height:100vh;display:flex;flex-direction:column}

/* ── Topbar ── */
.topbar{background:linear-gradient(135deg,#0a1628,#0f2044);padding:.7rem 1.5rem;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:100;box-shadow:0 2px 16px rgba(0,0,0,.3)}
.topbar-brand{font-family:'Bebas Neue',sans-serif;font-size:1.6rem;color:#fff;letter-spacing:.1em;display:flex;align-items:center;gap:8px;text-decoration:none}
.topbar-brand i{color:#f59e0b}
.topbar-right{display:flex;align-items:center;gap:12px}
.topbar-user{display:flex;align-items:center;gap:8px;color:rgba(255,255,255,.8);font-size:.88rem}
.avatar{width:34px;height:34px;border-radius:50%;background:#1e6fff;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.85rem}

/* ── Layout ── */
.layout{display:flex;flex:1}

/* ── Sidebar ── */
.sidebar{width:230px;background:linear-gradient(180deg,#0a1628,#0f2044);min-height:calc(100vh - 56px);padding:1.25rem .75rem;flex-shrink:0;position:sticky;top:56px;height:calc(100vh - 56px);overflow-y:auto}
.sb-label{font-size:.65rem;text-transform:uppercase;letter-spacing:.12em;color:rgba(255,255,255,.3);font-weight:700;padding:.75rem .75rem .3rem;margin-top:.4rem}
.sb-link{display:flex;align-items:center;gap:10px;padding:.6rem .75rem;color:rgba(255,255,255,.65);border-radius:8px;font-size:.88rem;font-weight:500;transition:all .2s;text-decoration:none;margin-bottom:2px}
.sb-link:hover{background:rgba(30,111,255,.2);color:#fff}
.sb-link.active{background:#1e6fff;color:#fff;box-shadow:0 4px 12px rgba(30,111,255,.35)}
.sb-link i{width:18px;text-align:center;font-size:.95rem}
.sb-logout{color:rgba(239,68,68,.75)!important}
.sb-logout:hover{background:rgba(239,68,68,.1)!important;color:#ef4444!important}

/* ── Content ── */
.content{flex:1;padding:1.75rem;min-width:0;overflow-x:hidden}

/* ── Page header ── */
.pg-header{background:linear-gradient(135deg,#0a1628,#1a3060);border-radius:14px;padding:1.5rem 2rem;color:#fff;margin-bottom:1.5rem;position:relative;overflow:hidden}
.pg-header::after{content:'';position:absolute;top:-40px;right:-40px;width:160px;height:160px;background:rgba(255,255,255,.04);border-radius:50%}
.pg-header h1{font-family:'Bebas Neue',sans-serif;font-size:1.9rem;letter-spacing:.05em;margin-bottom:2px}
.pg-header p{color:rgba(255,255,255,.6);font-size:.88rem;margin:0}

/* ── Stat cards ── */
.stat-card{background:#fff;border-radius:14px;padding:1.25rem 1.5rem;border:1px solid #e2e8f0;box-shadow:0 2px 12px rgba(0,0,0,.06);display:flex;align-items:center;gap:1rem;transition:transform .2s,box-shadow .2s}
.stat-card:hover{transform:translateY(-2px);box-shadow:0 6px 24px rgba(0,0,0,.1)}
.stat-icon{width:52px;height:52px;border-radius:13px;display:flex;align-items:center;justify-content:center;font-size:1.4rem;flex-shrink:0}
.ic-blue{background:#dbeafe;color:#1e6fff}
.ic-green{background:#d1fae5;color:#10b981}
.ic-amber{background:#fef3c7;color:#f59e0b}
.ic-purple{background:#ede9fe;color:#7c3aed}
.stat-val{font-family:'Bebas Neue',sans-serif;font-size:1.9rem;color:#0a1628;letter-spacing:.03em;line-height:1}
.stat-lbl{font-size:.72rem;text-transform:uppercase;letter-spacing:.08em;color:#94a3b8;font-weight:700;margin-top:2px}

/* ── Cards ── */
.card2{background:#fff;border-radius:14px;border:1px solid #e2e8f0;box-shadow:0 2px 12px rgba(0,0,0,.05);overflow:hidden}
.card2-head{background:linear-gradient(135deg,#0a1628,#1a3060);color:#fff;padding:1rem 1.25rem;display:flex;align-items:center;justify-content:space-between}
.card2-head h5{font-family:'Bebas Neue',sans-serif;font-size:1.15rem;letter-spacing:.05em;margin:0}
.card2-body{padding:1.25rem}

/* ── Table ── */
.tbl{width:100%;border-collapse:separate;border-spacing:0}
.tbl thead th{background:#0a1628;color:#fff;padding:.75rem 1rem;font-family:'Bebas Neue',sans-serif;letter-spacing:.06em;font-size:.82rem;border:none}
.tbl thead th:first-child{border-radius:8px 0 0 0}
.tbl thead th:last-child{border-radius:0 8px 0 0}
.tbl tbody tr{border-bottom:1px solid #f1f5f9;transition:background .15s}
.tbl tbody tr:hover{background:#f8fafc}
.tbl tbody td{padding:.75rem 1rem;font-size:.86rem;vertical-align:middle}

/* ── Badges ── */
.badge2{display:inline-block;padding:3px 10px;border-radius:50px;font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em}
.b-pending{background:#fef3c7;color:#92400e}
.b-confirmed{background:#d1fae5;color:#065f46}
.b-cancelled{background:#fee2e2;color:#991b1b}
.b-completed{background:#d1fae5;color:#065f46}
.b-scheduled{background:#dbeafe;color:#1d4ed8}
.b-boarding{background:#ede9fe;color:#5b21b6}
.b-departed{background:#e0f2fe;color:#075985}
.b-checked_in{background:#d1fae5;color:#065f46}

/* ── Mini stat ── */
.mini-stat{background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:1rem 1.25rem;display:flex;align-items:center;gap:.75rem}
.mini-stat .ms-icon{width:40px;height:40px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1rem;flex-shrink:0}
.mini-stat .ms-val{font-family:'Bebas Neue',sans-serif;font-size:1.5rem;color:#0a1628;line-height:1}
.mini-stat .ms-lbl{font-size:.7rem;text-transform:uppercase;letter-spacing:.07em;color:#94a3b8;font-weight:700}

/* ── Quick actions ── */
.qa-btn{display:flex;align-items:center;gap:10px;padding:.7rem 1rem;border-radius:10px;text-decoration:none;font-size:.88rem;font-weight:600;transition:all .2s;border:none;width:100%;margin-bottom:6px}
.qa-btn:hover{filter:brightness(.95);transform:translateX(3px)}
.qa-blue{background:#e8f1ff;color:#1558d4}
.qa-green{background:#d1fae5;color:#065f46}
.qa-amber{background:#fef3c7;color:#92400e}
.qa-purple{background:#ede9fe;color:#6d28d9}

/* ── Flight row ── */
.fl-row{display:flex;align-items:center;gap:.75rem;padding:.65rem .75rem;border-radius:10px;border:1px solid #e2e8f0;margin-bottom:6px;transition:all .2s}
.fl-row:hover{border-color:#1e6fff;background:#f8fafc}
.fl-icon{width:38px;height:38px;border-radius:9px;background:#e8f1ff;color:#1e6fff;display:flex;align-items:center;justify-content:center;font-size:1rem;flex-shrink:0}
</style>
</head>
<body>

<!-- Topbar -->
<div class="topbar">
    <a href="/flight_reservation/admin/dashboard.php" class="topbar-brand">
        <i class="bi bi-airplane-fill"></i> SkyWave
    </a>
    <div class="topbar-right">
        <span style="color:rgba(255,255,255,.4);font-size:.8rem">
            <i class="bi bi-calendar3 me-1"></i><?= date('d M Y') ?>
        </span>
        <div class="topbar-user">
            <div class="avatar"><?= strtoupper(substr($_SESSION['name'],0,1)) ?></div>
            <span><?= htmlspecialchars($_SESSION['name']) ?></span>
        </div>
        <a href="/flight_reservation/auth/logout.php"
           class="btn btn-sm btn-outline-light" style="font-size:.8rem;padding:.3rem .75rem">
            <i class="bi bi-box-arrow-right me-1"></i>Logout
        </a>
    </div>
</div>

<div class="layout">

<!-- Sidebar -->
<div class="sidebar">
    <div class="sb-label">Main</div>
    <a href="dashboard.php" class="sb-link active"><i class="bi bi-speedometer2"></i> Dashboard</a>

    <div class="sb-label">Manage</div>
    <a href="flights.php"  class="sb-link"><i class="bi bi-airplane"></i> Flights</a>
    <a href="bookings.php" class="sb-link"><i class="bi bi-journal-bookmark"></i> Bookings</a>
    <a href="users.php"    class="sb-link"><i class="bi bi-people"></i> Users</a>
    <a href="payments.php" class="sb-link"><i class="bi bi-credit-card"></i> Payments</a>

    <div class="sb-label">System</div>
    <a href="/flight_reservation/index.php" class="sb-link"><i class="bi bi-house"></i> View Site</a>
    <a href="/flight_reservation/auth/logout.php" class="sb-link sb-logout"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<!-- Main Content -->
<div class="content">

    <!-- Header -->
    <div class="pg-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1><i class="bi bi-speedometer2 me-2"></i>Dashboard</h1>
                <p>Welcome back, <?= htmlspecialchars($_SESSION['name']) ?>! Here's your system overview.</p>
            </div>
            <a href="flights.php?action=add"
               style="background:#f59e0b;color:#0a1628;border:none;padding:.6rem 1.25rem;border-radius:8px;font-weight:700;font-size:.88rem;text-decoration:none;display:flex;align-items:center;gap:6px">
                <i class="bi bi-plus-lg"></i> Add Flight
            </a>
        </div>
    </div>

    <!-- Main Stats -->
    <div class="row g-3 mb-3">
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon ic-blue"><i class="bi bi-airplane-fill"></i></div>
                <div>
                    <div class="stat-val"><?= $totalFlights ?></div>
                    <div class="stat-lbl">Total Flights</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon ic-green"><i class="bi bi-journal-check"></i></div>
                <div>
                    <div class="stat-val"><?= $totalBookings ?></div>
                    <div class="stat-lbl">Bookings</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon ic-amber"><i class="bi bi-people-fill"></i></div>
                <div>
                    <div class="stat-val"><?= $totalUsers ?></div>
                    <div class="stat-lbl">Passengers</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon ic-purple"><i class="bi bi-cash-stack"></i></div>
                <div>
                    <div class="stat-val">$<?= number_format($totalRevenue,0) ?></div>
                    <div class="stat-lbl">Revenue</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Mini Stats -->
    <div class="row g-3 mb-3">
        <div class="col-md-6">
            <div class="mini-stat">
                <div class="ms-icon ic-amber"><i class="bi bi-hourglass-split"></i></div>
                <div>
                    <div class="ms-val"><?= $pendingBook ?></div>
                    <div class="ms-lbl">Pending Bookings</div>
                </div>
                <a href="bookings.php?status=pending"
                   style="margin-left:auto;background:#fef3c7;color:#92400e;border:none;padding:.35rem .85rem;border-radius:7px;font-size:.8rem;font-weight:600;text-decoration:none">
                    Review
                </a>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mini-stat">
                <div class="ms-icon ic-blue"><i class="bi bi-calendar-check"></i></div>
                <div>
                    <div class="ms-val"><?= $todayBook ?></div>
                    <div class="ms-lbl">Today's Bookings</div>
                </div>
                <a href="bookings.php"
                   style="margin-left:auto;background:#e8f1ff;color:#1558d4;border:none;padding:.35rem .85rem;border-radius:7px;font-size:.8rem;font-weight:600;text-decoration:none">
                    View All
                </a>
            </div>
        </div>
    </div>

    <!-- Bottom Row -->
    <div class="row g-3">

        <!-- Recent Bookings -->
        <div class="col-lg-7">
            <div class="card2">
                <div class="card2-head">
                    <h5><i class="bi bi-journal-bookmark me-2"></i>Recent Bookings</h5>
                    <a href="bookings.php" style="color:rgba(255,255,255,.7);font-size:.8rem;text-decoration:none">
                        View all <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="tbl">
                        <thead>
                            <tr>
                                <th>Ref</th>
                                <th>Passenger</th>
                                <th>Flight</th>
                                <th>Status</th>
                                <th>Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if(empty($recentBookings)): ?>
                            <tr><td colspan="5" style="text-align:center;padding:2.5rem;color:#94a3b8">
                                No bookings yet
                            </td></tr>
                        <?php else: ?>
                        <?php foreach($recentBookings as $b): ?>
                            <tr>
                                <td><code style="font-size:.78rem;background:#f1f5f9;padding:2px 6px;border-radius:4px">
                                    <?= $b['booking_ref'] ?>
                                </code></td>
                                <td style="font-weight:600;font-size:.85rem"><?= htmlspecialchars($b['pname']) ?></td>
                                <td>
                                    <span style="font-weight:600;font-size:.85rem;color:#0a1628"><?= $b['flight_number'] ?></span>
                                    <div style="font-size:.72rem;color:#94a3b8"><?= $b['origin'] ?> → <?= $b['destination'] ?></div>
                                </td>
                                <td><span class="badge2 b-<?= $b['status'] ?>"><?= $b['status'] ?></span></td>
                                <td style="font-weight:700;color:#0a1628">$<?= number_format($b['total_amount'],2) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="col-lg-5">

            <!-- Upcoming Flights -->
            <div class="card2 mb-3">
                <div class="card2-head">
                    <h5><i class="bi bi-airplane me-2"></i>Upcoming Flights</h5>
                    <a href="flights.php" style="color:rgba(255,255,255,.7);font-size:.8rem;text-decoration:none">
                        Manage <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                <div class="card2-body">
                    <?php if(empty($upcomingFlights)): ?>
                    <div style="text-align:center;color:#94a3b8;padding:1.5rem">No upcoming flights</div>
                    <?php else: ?>
                    <?php foreach($upcomingFlights as $f): ?>
                    <div class="fl-row">
                        <div class="fl-icon"><i class="bi bi-airplane-fill"></i></div>
                        <div style="flex:1;min-width:0">
                            <div style="font-weight:700;font-size:.85rem;color:#0a1628">
                                <?= $f['flight_number'] ?>
                                <span style="color:#64748b;font-weight:400"> <?= $f['origin_code'] ?> → <?= $f['dest_code'] ?></span>
                            </div>
                            <div style="font-size:.73rem;color:#94a3b8"><?= date('d M, H:i', strtotime($f['departure_time'])) ?></div>
                        </div>
                        <div style="text-align:right;flex-shrink:0">
                            <div style="font-size:.8rem;font-weight:700;color:#1e6fff"><?= $f['bcount'] ?> booked</div>
                            <span class="badge2 b-<?= $f['status'] ?>" style="font-size:.62rem"><?= $f['status'] ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card2">
                <div class="card2-head">
                    <h5><i class="bi bi-lightning-charge me-2"></i>Quick Actions</h5>
                </div>
                <div class="card2-body">
                    <a href="flights.php?action=add" class="qa-btn qa-blue">
                        <i class="bi bi-plus-circle"></i> Add New Flight
                    </a>
                    <a href="users.php" class="qa-btn qa-green">
                        <i class="bi bi-people"></i> Manage Users
                    </a>
                    <a href="bookings.php?status=pending" class="qa-btn qa-amber">
                        <i class="bi bi-hourglass"></i> Pending Bookings
                    </a>
                    <a href="payments.php" class="qa-btn qa-purple">
                        <i class="bi bi-credit-card"></i> View Payments
                    </a>
                </div>
            </div>
        </div>
    </div>

</div><!-- content -->
</div><!-- layout -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
