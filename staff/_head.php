<?php
// staff/_head.php
$currentFile = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $pageTitle ?? 'Staff' ?> — SkyWave</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'DM Sans',sans-serif;background:#f1f5f9;min-height:100vh;display:flex;flex-direction:column}
.topbar{background:linear-gradient(135deg,#0a1628,#0f2044);padding:.7rem 1.5rem;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:200;box-shadow:0 2px 16px rgba(0,0,0,.3)}
.topbar-brand{font-family:'Bebas Neue',sans-serif;font-size:1.6rem;color:#fff;letter-spacing:.1em;display:flex;align-items:center;gap:8px;text-decoration:none}
.topbar-brand i{color:#f59e0b}
.topbar-right{display:flex;align-items:center;gap:10px}
.avatar{width:34px;height:34px;border-radius:50%;background:#7c3aed;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.85rem;flex-shrink:0}
.layout{display:flex;flex:1;min-height:calc(100vh - 56px)}
.sidebar{width:225px;background:linear-gradient(180deg,#0a1628,#0f2044);padding:1.25rem .75rem;flex-shrink:0;position:sticky;top:56px;height:calc(100vh - 56px);overflow-y:auto}
.sb-label{font-size:.62rem;text-transform:uppercase;letter-spacing:.14em;color:rgba(255,255,255,.28);font-weight:700;padding:.8rem .75rem .3rem}
.sb-link{display:flex;align-items:center;gap:9px;padding:.58rem .75rem;color:rgba(255,255,255,.62);border-radius:8px;font-size:.875rem;font-weight:500;transition:all .18s;text-decoration:none;margin-bottom:2px}
.sb-link:hover{background:rgba(124,58,237,.25);color:#fff}
.sb-link.active{background:#7c3aed;color:#fff;box-shadow:0 4px 14px rgba(124,58,237,.38)}
.sb-link i{width:17px;text-align:center;font-size:.92rem}
.sb-danger{color:rgba(239,68,68,.72)!important}
.sb-danger:hover{background:rgba(239,68,68,.1)!important;color:#ef4444!important}
.content{flex:1;padding:1.75rem;min-width:0;overflow-x:hidden}
.pg-header{background:linear-gradient(135deg,#1e1b4b,#3730a3);border-radius:14px;padding:1.5rem 2rem;color:#fff;margin-bottom:1.5rem;position:relative;overflow:hidden}
.pg-header::before{content:'';position:absolute;top:-50px;right:-50px;width:180px;height:180px;background:rgba(255,255,255,.04);border-radius:50%}
.pg-header h1{font-family:'Bebas Neue',sans-serif;font-size:1.85rem;letter-spacing:.05em;margin-bottom:3px}
.pg-header p{color:rgba(255,255,255,.58);font-size:.86rem;margin:0}
.card2{background:#fff;border-radius:14px;border:1px solid #e2e8f0;box-shadow:0 2px 12px rgba(0,0,0,.05);overflow:hidden;margin-bottom:1.25rem}
.card2-head{background:linear-gradient(135deg,#1e1b4b,#3730a3);color:#fff;padding:.9rem 1.25rem;display:flex;align-items:center;justify-content:space-between}
.card2-head h5{font-family:'Bebas Neue',sans-serif;font-size:1.12rem;letter-spacing:.05em;margin:0}
.card2-body{padding:1.25rem}
.tbl{width:100%;border-collapse:separate;border-spacing:0}
.tbl thead th{background:#1e1b4b;color:#fff;padding:.72rem 1rem;font-family:'Bebas Neue',sans-serif;letter-spacing:.06em;font-size:.8rem;border:none;white-space:nowrap}
.tbl thead th:first-child{border-radius:8px 0 0 0}
.tbl thead th:last-child{border-radius:0 8px 0 0}
.tbl tbody tr{transition:background .12s}
.tbl tbody tr:hover{background:#f8fafc}
.tbl tbody td{padding:.75rem 1rem;font-size:.855rem;vertical-align:middle;border-bottom:1px solid #f1f5f9}
.badge2{display:inline-block;padding:3px 9px;border-radius:50px;font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em}
.b-pending{background:#fef3c7;color:#92400e} .b-confirmed{background:#d1fae5;color:#065f46}
.b-cancelled{background:#fee2e2;color:#991b1b} .b-completed{background:#d1fae5;color:#065f46}
.b-scheduled{background:#dbeafe;color:#1d4ed8} .b-checked_in{background:#d1fae5;color:#065f46}
.b-boarding{background:#ede9fe;color:#5b21b6}  .b-departed{background:#e0f2fe;color:#075985}
.b-delayed{background:#fef3c7;color:#92400e}   .b-arrived{background:#d1fae5;color:#065f46}
.btn-purple{background:#7c3aed;color:#fff;border:none;border-radius:8px;padding:.6rem 1.4rem;font-weight:600;font-size:.9rem;cursor:pointer;transition:all .2s;display:inline-flex;align-items:center;gap:6px;text-decoration:none}
.btn-purple:hover{background:#6d28d9;color:#fff;transform:translateY(-1px);box-shadow:0 4px 14px rgba(124,58,237,.35)}
.btn-green{background:#10b981;color:#fff;border:none;border-radius:8px;padding:.5rem 1.1rem;font-weight:600;font-size:.85rem;cursor:pointer;transition:all .2s;display:inline-flex;align-items:center;gap:5px;text-decoration:none}
.btn-green:hover{background:#059669;color:#fff}
.btn-gray{background:#f1f5f9;color:#475569;border:1.5px solid #e2e8f0;border-radius:8px;padding:.5rem 1rem;font-weight:600;font-size:.85rem;cursor:pointer;transition:all .2s;display:inline-flex;align-items:center;gap:5px;text-decoration:none}
.btn-gray:hover{background:#e2e8f0}
.search-bar{background:#fff;border-radius:12px;border:1px solid #e2e8f0;padding:.85rem 1.1rem;margin-bottom:1.1rem;display:flex;gap:.6rem;align-items:center}
.search-bar input,.search-bar select{border:1.5px solid #e2e8f0;border-radius:8px;padding:.5rem .85rem;font-family:'DM Sans',sans-serif;font-size:.88rem;background:#fff;transition:border-color .2s}
.search-bar input{flex:1}
.search-bar input:focus,.search-bar select:focus{outline:none;border-color:#7c3aed}
.stat-card{background:#fff;border-radius:12px;padding:1.1rem 1.25rem;border:1px solid #e2e8f0;box-shadow:0 2px 8px rgba(0,0,0,.04);display:flex;align-items:center;gap:.85rem}
.stat-icon{width:46px;height:46px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.25rem;flex-shrink:0}
.ic-purple{background:#ede9fe;color:#7c3aed} .ic-blue{background:#dbeafe;color:#1e6fff}
.ic-green{background:#d1fae5;color:#10b981}  .ic-amber{background:#fef3c7;color:#f59e0b}
.stat-val{font-family:'Bebas Neue',sans-serif;font-size:1.75rem;color:#0a1628;line-height:1}
.stat-lbl{font-size:.7rem;text-transform:uppercase;letter-spacing:.08em;color:#94a3b8;font-weight:700}
.empty-state{text-align:center;padding:2.5rem 1rem;color:#94a3b8}
.empty-state i{font-size:2.5rem;margin-bottom:.75rem;display:block;opacity:.4}
.form-label2{font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#64748b;margin-bottom:4px;display:block}
.form-control2{border:1.5px solid #e2e8f0;border-radius:8px;padding:.58rem .9rem;font-family:'DM Sans',sans-serif;font-size:.9rem;width:100%;transition:all .2s;background:#fff}
.form-control2:focus{outline:none;border-color:#7c3aed;box-shadow:0 0 0 3px rgba(124,58,237,.1)}
</style>
</head>
<body>
<div class="topbar">
    <a href="/flight_reservation/staff/dashboard.php" class="topbar-brand">
        <i class="bi bi-airplane-fill"></i> SkyWave
        <span style="font-size:.75rem;background:#7c3aed;padding:2px 8px;border-radius:50px;letter-spacing:.08em;margin-left:4px">STAFF</span>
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
<div class="sidebar">
    <div style="text-align:center;padding:.5rem 0 1rem">
        <div class="avatar" style="width:46px;height:46px;font-size:1.1rem;margin:0 auto .5rem"><?= strtoupper(substr($_SESSION['name'],0,1)) ?></div>
        <div style="font-size:.85rem;color:#fff;font-weight:600"><?= htmlspecialchars($_SESSION['name']) ?></div>
        <div style="font-size:.7rem;color:rgba(255,255,255,.38)">Staff Member</div>
    </div>
    <div class="sb-label">Main</div>
    <a href="dashboard.php" class="sb-link <?= $currentFile==='dashboard.php'?'active':'' ?>"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <div class="sb-label">Operations</div>
    <a href="bookings.php"  class="sb-link <?= $currentFile==='bookings.php' ?'active':'' ?>"><i class="bi bi-journal-bookmark"></i> Bookings</a>
    <a href="checkin.php"   class="sb-link <?= $currentFile==='checkin.php'  ?'active':'' ?>"><i class="bi bi-person-check"></i> Check-In</a>
    <a href="flights.php"   class="sb-link <?= $currentFile==='flights.php'  ?'active':'' ?>"><i class="bi bi-airplane"></i> Flight Status</a>
    <div class="sb-label">System</div>
    <a href="/flight_reservation/auth/logout.php" class="sb-link sb-danger"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>
<div class="content">
