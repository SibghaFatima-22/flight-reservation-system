<?php
// passenger/_head.php
$currentFile = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $pageTitle ?? 'My Portal' ?> — SkyWave</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'DM Sans',sans-serif;background:#f1f5f9;min-height:100vh;display:flex;flex-direction:column}
/* Topbar */
.topbar{background:linear-gradient(135deg,#0a1628,#0f2044);padding:.7rem 1.5rem;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:200;box-shadow:0 2px 16px rgba(0,0,0,.3)}
.topbar-brand{font-family:'Bebas Neue',sans-serif;font-size:1.6rem;color:#fff;letter-spacing:.1em;display:flex;align-items:center;gap:8px;text-decoration:none}
.topbar-brand i{color:#f59e0b}
.topbar-right{display:flex;align-items:center;gap:10px}
.avatar{width:34px;height:34px;border-radius:50%;background:#1e6fff;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.85rem;flex-shrink:0}
/* Layout */
.layout{display:flex;flex:1;min-height:calc(100vh - 56px)}
/* Sidebar */
.sidebar{width:225px;background:linear-gradient(180deg,#0a1628,#0f2044);padding:1.25rem .75rem;flex-shrink:0;position:sticky;top:56px;height:calc(100vh - 56px);overflow-y:auto}
.sb-label{font-size:.62rem;text-transform:uppercase;letter-spacing:.14em;color:rgba(255,255,255,.28);font-weight:700;padding:.8rem .75rem .3rem}
.sb-link{display:flex;align-items:center;gap:9px;padding:.58rem .75rem;color:rgba(255,255,255,.62);border-radius:8px;font-size:.875rem;font-weight:500;transition:all .18s;text-decoration:none;margin-bottom:2px}
.sb-link:hover{background:rgba(30,111,255,.18);color:#fff}
.sb-link.active{background:#1e6fff;color:#fff;box-shadow:0 4px 14px rgba(30,111,255,.38)}
.sb-link i{width:17px;text-align:center;font-size:.92rem}
.sb-danger{color:rgba(239,68,68,.72)!important}
.sb-danger:hover{background:rgba(239,68,68,.1)!important;color:#ef4444!important}
/* Content */
.content{flex:1;padding:1.75rem;min-width:0;overflow-x:hidden}
/* Cards */
.pg-header{background:linear-gradient(135deg,#0a1628,#1a3060);border-radius:14px;padding:1.5rem 2rem;color:#fff;margin-bottom:1.5rem;position:relative;overflow:hidden}
.pg-header::before{content:'';position:absolute;top:-50px;right:-50px;width:180px;height:180px;background:rgba(255,255,255,.04);border-radius:50%}
.pg-header h1{font-family:'Bebas Neue',sans-serif;font-size:1.85rem;letter-spacing:.05em;margin-bottom:3px}
.pg-header p{color:rgba(255,255,255,.58);font-size:.86rem;margin:0}
.card2{background:#fff;border-radius:14px;border:1px solid #e2e8f0;box-shadow:0 2px 12px rgba(0,0,0,.05);overflow:hidden;margin-bottom:1.25rem}
.card2-head{background:linear-gradient(135deg,#0a1628,#1a3060);color:#fff;padding:.9rem 1.25rem;display:flex;align-items:center;justify-content:space-between}
.card2-head h5{font-family:'Bebas Neue',sans-serif;font-size:1.12rem;letter-spacing:.05em;margin:0}
.card2-body{padding:1.25rem}
/* Table */
.tbl{width:100%;border-collapse:separate;border-spacing:0}
.tbl thead th{background:#0a1628;color:#fff;padding:.72rem 1rem;font-family:'Bebas Neue',sans-serif;letter-spacing:.06em;font-size:.8rem;border:none;white-space:nowrap}
.tbl thead th:first-child{border-radius:8px 0 0 0}
.tbl thead th:last-child{border-radius:0 8px 0 0}
.tbl tbody tr{transition:background .12s}
.tbl tbody tr:hover{background:#f8fafc}
.tbl tbody td{padding:.75rem 1rem;font-size:.855rem;vertical-align:middle;border-bottom:1px solid #f1f5f9}
/* Badges */
.badge2{display:inline-block;padding:3px 9px;border-radius:50px;font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em}
.b-pending{background:#fef3c7;color:#92400e} .b-confirmed{background:#d1fae5;color:#065f46}
.b-cancelled{background:#fee2e2;color:#991b1b} .b-completed{background:#d1fae5;color:#065f46}
.b-scheduled{background:#dbeafe;color:#1d4ed8} .b-checked_in{background:#d1fae5;color:#065f46}
/* Buttons */
.btn-sky{background:#1e6fff;color:#fff;border:none;border-radius:8px;padding:.6rem 1.4rem;font-weight:600;font-size:.9rem;cursor:pointer;transition:all .2s;display:inline-flex;align-items:center;gap:6px;text-decoration:none}
.btn-sky:hover{background:#1558d4;color:#fff;transform:translateY(-1px);box-shadow:0 4px 14px rgba(30,111,255,.35)}
.btn-outline{background:#fff;color:#1e6fff;border:1.5px solid #1e6fff;border-radius:8px;padding:.58rem 1.25rem;font-weight:600;font-size:.9rem;cursor:pointer;transition:all .2s;display:inline-flex;align-items:center;gap:6px;text-decoration:none}
.btn-outline:hover{background:#e8f1ff;color:#1558d4}
.btn-gray{background:#f1f5f9;color:#475569;border:1.5px solid #e2e8f0;border-radius:8px;padding:.58rem 1.25rem;font-weight:600;font-size:.9rem;cursor:pointer;transition:all .2s;display:inline-flex;align-items:center;gap:6px;text-decoration:none}
.btn-gray:hover{background:#e2e8f0;color:#1e293b}
/* Forms */
.form-label2{font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#64748b;margin-bottom:4px;display:block}
.form-control2,.form-select2{border:1.5px solid #e2e8f0;border-radius:8px;padding:.58rem .9rem;font-family:'DM Sans',sans-serif;font-size:.9rem;width:100%;transition:border-color .2s,box-shadow .2s;background:#fff}
.form-control2:focus,.form-select2:focus{outline:none;border-color:#1e6fff;box-shadow:0 0 0 3px rgba(30,111,255,.1)}
/* Flight card */
.flight-item{background:#fff;border:1.5px solid #e2e8f0;border-radius:14px;padding:1.25rem 1.5rem;margin-bottom:.85rem;transition:all .2s;cursor:pointer}
.flight-item:hover{border-color:#1e6fff;box-shadow:0 4px 20px rgba(30,111,255,.12);transform:translateY(-2px)}
.route-big{font-family:'Bebas Neue',sans-serif;font-size:1.7rem;color:#0a1628;letter-spacing:.05em}
.route-arrow{color:#1e6fff;margin:0 .4rem;font-size:1.2rem}
/* Stat mini */
.stat-mini{background:#fff;border-radius:12px;padding:1.1rem 1.25rem;border:1px solid #e2e8f0;box-shadow:0 2px 8px rgba(0,0,0,.04)}
.stat-mini .val{font-family:'Bebas Neue',sans-serif;font-size:1.8rem;color:#0a1628;line-height:1}
.stat-mini .lbl{font-size:.7rem;text-transform:uppercase;letter-spacing:.08em;color:#94a3b8;font-weight:700;margin-top:2px}
.empty-state{text-align:center;padding:3rem 1rem;color:#94a3b8}
.empty-state i{font-size:2.5rem;margin-bottom:.75rem;display:block;opacity:.4}
</style>
</head>
<body>
<!-- Topbar -->
<div class="topbar">
    <a href="/flight_reservation/index.php" class="topbar-brand">
        <i class="bi bi-airplane-fill"></i> SkyWave
    </a>
    <div class="topbar-right">
        <div style="display:flex;align-items:center;gap:7px;color:rgba(255,255,255,.75);font-size:.85rem">
            <div class="avatar"><?= strtoupper(substr($_SESSION['name'],0,1)) ?></div>
            <span class="d-none d-md-inline"><?= htmlspecialchars($_SESSION['name']) ?></span>
        </div>
        <a href="/flight_reservation/auth/logout.php" class="btn btn-sm btn-outline-light" style="font-size:.78rem;padding:.3rem .7rem">
            <i class="bi bi-box-arrow-right"></i>
        </a>
    </div>
</div>
<div class="layout">
<!-- Sidebar -->
<div class="sidebar">
    <div style="text-align:center;padding:.5rem 0 1rem">
        <div class="avatar" style="width:48px;height:48px;font-size:1.1rem;margin:0 auto .5rem"><?= strtoupper(substr($_SESSION['name'],0,1)) ?></div>
        <div style="font-size:.85rem;color:#fff;font-weight:600"><?= htmlspecialchars($_SESSION['name']) ?></div>
        <div style="font-size:.7rem;color:rgba(255,255,255,.38)">Passenger</div>
    </div>
    <div class="sb-label">My Account</div>
    <a href="dashboard.php"     class="sb-link <?= $currentFile==='dashboard.php'     ?'active':'' ?>"><i class="bi bi-house"></i> Dashboard</a>
    <a href="my_bookings.php"   class="sb-link <?= $currentFile==='my_bookings.php'   ?'active':'' ?>"><i class="bi bi-ticket-perforated"></i> My Bookings</a>
    <div class="sb-label">Book a Flight</div>
    <a href="search_flights.php" class="sb-link <?= $currentFile==='search_flights.php'?'active':'' ?>"><i class="bi bi-search"></i> Search Flights</a>
    <div class="sb-label">System</div>
    <a href="/flight_reservation/index.php" class="sb-link"><i class="bi bi-globe"></i> Home Page</a>
    <a href="/flight_reservation/auth/logout.php" class="sb-link sb-danger"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>
<div class="content">
