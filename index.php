<?php
require_once 'config/db.php';

// Fetch upcoming flights
$flights = $conn->query("
    SELECT * FROM flights
    WHERE status='scheduled' AND departure_time > NOW()
    ORDER BY departure_time ASC LIMIT 6
")->fetch_all(MYSQLI_ASSOC);

// Stats
$totalFlights   = $conn->query("SELECT COUNT(*) as c FROM flights")->fetch_assoc()['c'];
$totalPassengers= $conn->query("SELECT COUNT(*) as c FROM users WHERE role='passenger'")->fetch_assoc()['c'];
$totalBookings  = $conn->query("SELECT COUNT(*) as c FROM bookings WHERE status='confirmed'")->fetch_assoc()['c'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SkyWave Airlines — Book Your Flight</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'DM Sans',sans-serif;background:#f1f5f9;color:#1e293b}
a{text-decoration:none}

/* ── Navbar ── */
.navbar{background:linear-gradient(135deg,#0a1628,#0f2044);padding:.75rem 0;position:sticky;top:0;z-index:1000;box-shadow:0 2px 20px rgba(0,0,0,.3)}
.brand{font-family:'Bebas Neue',sans-serif;font-size:1.8rem;color:#fff;letter-spacing:.1em;display:flex;align-items:center;gap:8px}
.brand i{color:#f59e0b}
.nav-link-custom{color:rgba(255,255,255,.75);font-size:.88rem;font-weight:500;padding:.4rem .75rem;border-radius:7px;transition:all .2s}
.nav-link-custom:hover{background:rgba(255,255,255,.1);color:#fff}
.btn-login{background:transparent;border:1.5px solid rgba(255,255,255,.4);color:#fff;padding:.38rem 1rem;border-radius:7px;font-size:.85rem;font-weight:600;transition:all .2s}
.btn-login:hover{background:rgba(255,255,255,.1);color:#fff;border-color:rgba(255,255,255,.7)}
.btn-register{background:#f59e0b;color:#0a1628;border:none;padding:.42rem 1.1rem;border-radius:7px;font-size:.85rem;font-weight:700;transition:all .2s}
.btn-register:hover{background:#d97706;color:#fff;transform:translateY(-1px)}

/* ── Hero ── */
.hero{background:linear-gradient(160deg,#0a1628 0%,#0f2044 55%,#0e2d6b 100%);min-height:88vh;display:flex;align-items:center;position:relative;overflow:hidden;padding:4rem 0 6rem}
.hero::before{content:'';position:absolute;top:-100px;right:-100px;width:700px;height:700px;background:radial-gradient(circle,rgba(30,111,255,.12) 0%,transparent 70%);border-radius:50%;pointer-events:none}
.hero::after{content:'';position:absolute;bottom:0;left:0;right:0;height:80px;background:#f1f5f9;clip-path:ellipse(55% 100% at 50% 100%)}
.hero-tag{display:inline-flex;align-items:center;gap:6px;background:rgba(245,158,11,.15);border:1px solid rgba(245,158,11,.3);color:#f59e0b;padding:.35rem .9rem;border-radius:50px;font-size:.78rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;margin-bottom:1.25rem}
.hero-title{font-family:'Bebas Neue',sans-serif;font-size:clamp(3.5rem,8vw,6.5rem);line-height:.95;letter-spacing:.04em;color:#fff;margin-bottom:1.25rem}
.hero-title .accent{color:#f59e0b}
.hero-sub{color:rgba(255,255,255,.65);font-size:1.05rem;line-height:1.7;max-width:460px;font-weight:300;margin-bottom:2rem}
.hero-btns{display:flex;gap:.75rem;flex-wrap:wrap}
.btn-hero-primary{background:#1e6fff;color:#fff;border:none;padding:.75rem 1.75rem;border-radius:9px;font-weight:700;font-size:.95rem;transition:all .2s;display:inline-flex;align-items:center;gap:7px}
.btn-hero-primary:hover{background:#1558d4;color:#fff;transform:translateY(-2px);box-shadow:0 6px 20px rgba(30,111,255,.4)}
.btn-hero-outline{background:transparent;border:2px solid rgba(255,255,255,.3);color:#fff;padding:.72rem 1.5rem;border-radius:9px;font-weight:600;font-size:.95rem;transition:all .2s;display:inline-flex;align-items:center;gap:7px}
.btn-hero-outline:hover{background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.6);color:#fff}
.hero-stats{display:flex;gap:2rem;margin-top:2.5rem;flex-wrap:wrap}
.hero-stat-val{font-family:'Bebas Neue',sans-serif;font-size:2.2rem;color:#f59e0b;letter-spacing:.03em;line-height:1}
.hero-stat-lbl{font-size:.72rem;color:rgba(255,255,255,.45);text-transform:uppercase;letter-spacing:.1em;font-weight:600}
.hero-plane{position:absolute;right:5%;top:50%;transform:translateY(-50%) rotate(-15deg);font-size:18rem;color:rgba(255,255,255,.03);pointer-events:none}

/* ── Search Card ── */
.search-section{margin-top:-40px;position:relative;z-index:10;padding-bottom:3rem}
.search-card{background:#fff;border-radius:20px;box-shadow:0 8px 40px rgba(0,0,0,.12);padding:2rem;border:1px solid #e2e8f0}
.search-label{font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.1em;color:#94a3b8;margin-bottom:5px;display:block}
.search-card .form-control,.search-card .form-select{border:1.5px solid #e2e8f0;border-radius:9px;padding:.62rem 1rem;font-family:'DM Sans',sans-serif;font-size:.92rem;transition:all .2s}
.search-card .form-control:focus,.search-card .form-select:focus{border-color:#1e6fff;box-shadow:0 0 0 3px rgba(30,111,255,.1);outline:none}
.btn-search{background:linear-gradient(135deg,#1e6fff,#1558d4);color:#fff;border:none;border-radius:9px;padding:.68rem 1.5rem;font-weight:700;font-size:.92rem;width:100%;transition:all .2s;display:flex;align-items:center;justify-content:center;gap:7px}
.btn-search:hover{transform:translateY(-1px);box-shadow:0 4px 16px rgba(30,111,255,.4)}

/* ── Section Headers ── */
.section-tag{font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.12em;color:#1e6fff;margin-bottom:.5rem}
.section-title{font-family:'Bebas Neue',sans-serif;font-size:2.4rem;letter-spacing:.04em;color:#0a1628;margin-bottom:.4rem}
.section-sub{color:#64748b;font-size:.95rem;margin-bottom:2rem}

/* ── Flight Cards ── */
.flight-card{background:#fff;border:1.5px solid #e2e8f0;border-radius:16px;padding:1.25rem 1.5rem;transition:all .25s;height:100%}
.flight-card:hover{border-color:#1e6fff;box-shadow:0 8px 32px rgba(30,111,255,.12);transform:translateY(-4px)}
.route-display{font-family:'Bebas Neue',sans-serif;font-size:1.6rem;color:#0a1628;letter-spacing:.04em}
.route-arrow{color:#1e6fff;margin:0 .3rem;font-size:1.1rem}
.price-badge{background:#e8f1ff;color:#1e6fff;padding:3px 10px;border-radius:50px;font-size:.78rem;font-weight:700}
.price-badge.biz{background:#fef3c7;color:#92400e}
.flight-meta{font-size:.78rem;color:#94a3b8;display:flex;align-items:center;gap:4px}
.status-dot{width:7px;height:7px;border-radius:50%;background:#10b981;display:inline-block}

/* ── Features ── */
.features-section{background:#fff;padding:5rem 0}
.feature-box{text-align:center;padding:2rem 1.5rem;border-radius:16px;border:1px solid #e2e8f0;transition:all .25s;height:100%}
.feature-box:hover{border-color:#1e6fff;box-shadow:0 8px 32px rgba(30,111,255,.1);transform:translateY(-4px)}
.feature-icon{width:64px;height:64px;border-radius:18px;display:flex;align-items:center;justify-content:center;font-size:1.6rem;margin:0 auto 1.1rem}

/* ── Why Us ── */
.why-section{background:linear-gradient(160deg,#0a1628,#0f2044);padding:5rem 0;color:#fff}
.why-item{display:flex;gap:1rem;margin-bottom:1.75rem}
.why-num{font-family:'Bebas Neue',sans-serif;font-size:2.5rem;color:rgba(245,158,11,.3);letter-spacing:.05em;line-height:1;flex-shrink:0;width:50px}
.why-title{font-weight:700;color:#fff;margin-bottom:.25rem}
.why-desc{font-size:.88rem;color:rgba(255,255,255,.5);line-height:1.6}

/* ── CTA ── */
.cta-section{background:linear-gradient(135deg,#1e6fff,#0a1628);padding:5rem 0;text-align:center;color:#fff}
.cta-title{font-family:'Bebas Neue',sans-serif;font-size:3.5rem;letter-spacing:.04em;margin-bottom:1rem}
.btn-cta{background:#f59e0b;color:#0a1628;border:none;padding:.85rem 2.5rem;border-radius:10px;font-weight:700;font-size:1rem;transition:all .2s;display:inline-flex;align-items:center;gap:8px}
.btn-cta:hover{background:#d97706;color:#fff;transform:translateY(-2px);box-shadow:0 6px 24px rgba(245,158,11,.4)}

/* ── Footer ── */
.footer{background:#0a1628;color:rgba(255,255,255,.6);padding:3.5rem 0 1.5rem}
.footer-brand{font-family:'Bebas Neue',sans-serif;font-size:1.9rem;color:#fff;letter-spacing:.1em;display:flex;align-items:center;gap:8px;margin-bottom:.5rem}
.footer-brand i{color:#f59e0b}
.footer-h{font-size:.7rem;text-transform:uppercase;letter-spacing:.12em;color:rgba(255,255,255,.35);font-weight:700;margin-bottom:.75rem}
.footer-link{color:rgba(255,255,255,.55);font-size:.875rem;display:block;padding:3px 0;transition:color .2s}
.footer-link:hover{color:#fff}
.footer-social a{width:34px;height:34px;border-radius:8px;background:rgba(255,255,255,.07);color:rgba(255,255,255,.55);display:inline-flex;align-items:center;justify-content:center;margin-right:6px;font-size:.9rem;transition:all .2s}
.footer-social a:hover{background:#1e6fff;color:#fff}
.badge-sched{background:#dbeafe;color:#1d4ed8;padding:2px 8px;border-radius:50px;font-size:.68rem;font-weight:700;text-transform:uppercase}
</style>
</head>
<body>

<!-- ── NAVBAR ── -->
<nav class="navbar">
  <div class="container">
    <div class="d-flex align-items-center justify-content-between w-100">
      <a href="index.php" class="brand"><i class="bi bi-airplane-fill"></i> SkyWave</a>
      <div class="d-flex align-items-center gap-2">
        <a href="passenger/search_flights.php" class="nav-link-custom d-none d-md-block">
            <i class="bi bi-search me-1"></i>Flights
        </a>
        <?php if(isLoggedIn()): ?>
        <a href="<?= $_SESSION['role'] ?>/dashboard.php" class="nav-link-custom">
            <i class="bi bi-speedometer2 me-1"></i>Dashboard
        </a>
        <a href="auth/logout.php" class="btn-login">Logout</a>
        <?php else: ?>
        <a href="auth/login.php"    class="btn-login">Login</a>
        <a href="auth/register.php" class="btn-register">Register Free</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>

<!-- ── HERO ── -->
<section class="hero">
  <i class="bi bi-airplane-fill hero-plane"></i>
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-7">
        <div class="hero-tag"><i class="bi bi-stars"></i> #1 Flight Booking Platform</div>
        <h1 class="hero-title">
          FLY TO<br>
          <span class="accent">ANYWHERE.</span><br>
          ANYTIME.
        </h1>
        <p class="hero-sub">Book flights to 200+ destinations worldwide. Fast, simple, and always the best price. Your journey starts here.</p>
        <div class="hero-btns">
          <a href="passenger/search_flights.php" class="btn-hero-primary">
            <i class="bi bi-search"></i> Search Flights
          </a>
          <?php if(!isLoggedIn()): ?>
          <a href="auth/register.php" class="btn-hero-outline">
            <i class="bi bi-person-plus"></i> Create Account
          </a>
          <?php endif; ?>
        </div>
        <div class="hero-stats">
          <div>
            <div class="hero-stat-val"><?= $totalFlights ?>+</div>
            <div class="hero-stat-lbl">Active Flights</div>
          </div>
          <div style="width:1px;background:rgba(255,255,255,.1)"></div>
          <div>
            <div class="hero-stat-val"><?= $totalPassengers ?>+</div>
            <div class="hero-stat-lbl">Passengers</div>
          </div>
          <div style="width:1px;background:rgba(255,255,255,.1)"></div>
          <div>
            <div class="hero-stat-val"><?= $totalBookings ?>+</div>
            <div class="hero-stat-lbl">Bookings</div>
          </div>
          <div style="width:1px;background:rgba(255,255,255,.1)"></div>
          <div>
            <div class="hero-stat-val">99%</div>
            <div class="hero-stat-lbl">On Time</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ── SEARCH ── -->
<section class="search-section">
  <div class="container">
    <div class="search-card">
      <div class="d-flex align-items-center gap-3 mb-3 flex-wrap">
        <h5 style="font-family:'Bebas Neue',sans-serif;font-size:1.3rem;letter-spacing:.05em;color:#0a1628;margin:0">
          <i class="bi bi-search text-primary me-2"></i>Quick Search
        </h5>
        <div class="d-flex gap-3 ms-auto">
          <div class="form-check"><input class="form-check-input" type="radio" name="trip" id="ow" checked><label class="form-check-label small fw-semibold" for="ow">One Way</label></div>
          <div class="form-check"><input class="form-check-input" type="radio" name="trip" id="rt"><label class="form-check-label small fw-semibold" for="rt">Round Trip</label></div>
        </div>
      </div>
      <form action="passenger/search_flights.php" method="GET">
        <div class="row g-2 align-items-end">
          <div class="col-md-3">
            <span class="search-label">From</span>
            <input type="text" name="origin" class="form-control" placeholder="City or airport">
          </div>
          <div class="col-md-3">
            <span class="search-label">To</span>
            <input type="text" name="destination" class="form-control" placeholder="City or airport">
          </div>
          <div class="col-md-2">
            <span class="search-label">Date</span>
            <input type="date" name="date" class="form-control" min="<?= date('Y-m-d') ?>">
          </div>
          <div class="col-md-2">
            <span class="search-label">Class</span>
            <select name="class" class="form-select">
              <option value="">Any Class</option>
              <option value="economy">Economy</option>
              <option value="business">Business</option>
            </select>
          </div>
          <div class="col-md-1">
            <span class="search-label">Pax</span>
            <select name="passengers" class="form-select">
              <?php for($i=1;$i<=9;$i++): ?>
              <option value="<?=$i?>"><?=$i?></option>
              <?php endfor; ?>
            </select>
          </div>
          <div class="col-md-1">
            <button type="submit" class="btn-search">
              <i class="bi bi-search"></i>
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>
</section>

<!-- ── UPCOMING FLIGHTS ── -->
<?php if(!empty($flights)): ?>
<section style="padding:1rem 0 4rem">
  <div class="container">
    <div class="d-flex justify-content-between align-items-end mb-4">
      <div>
        <div class="section-tag">✈️ Available Now</div>
        <div class="section-title">Upcoming Flights</div>
        <div class="section-sub" style="margin-bottom:0">Book your seat on these scheduled departures</div>
      </div>
      <a href="passenger/search_flights.php" style="color:#1e6fff;font-size:.88rem;font-weight:600;white-space:nowrap">
        View all <i class="bi bi-arrow-right ms-1"></i>
      </a>
    </div>
    <div class="row g-3">
      <?php foreach($flights as $f): ?>
      <div class="col-md-6 col-lg-4">
        <a href="<?= isLoggedIn() && $_SESSION['role']==='passenger' ? 'passenger/book_flight.php?flight_id='.$f['id'] : 'auth/login.php' ?>">
          <div class="flight-card">
            <div class="d-flex justify-content-between align-items-start mb-2">
              <div>
                <div class="flight-meta mb-1">
                  <div class="status-dot"></div>
                  <?= htmlspecialchars($f['flight_number']) ?> · <?= htmlspecialchars($f['airline']) ?>
                </div>
                <div class="route-display">
                  <?= htmlspecialchars($f['origin_code']) ?>
                  <span class="route-arrow"><i class="bi bi-arrow-right"></i></span>
                  <?= htmlspecialchars($f['dest_code']) ?>
                </div>
                <div style="font-size:.78rem;color:#94a3b8"><?= htmlspecialchars($f['origin']) ?> → <?= htmlspecialchars($f['destination']) ?></div>
              </div>
              <span class="badge-sched">Scheduled</span>
            </div>
            <div style="border-top:1px solid #f1f5f9;padding-top:.75rem;margin-top:.75rem;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:.5rem">
              <div>
                <div style="font-size:.72rem;color:#94a3b8;font-weight:700;text-transform:uppercase;letter-spacing:.07em">Departure</div>
                <div style="font-weight:600;font-size:.88rem;color:#0a1628"><?= date('d M Y · H:i', strtotime($f['departure_time'])) ?></div>
                <div style="font-size:.75rem;color:#64748b"><i class="bi bi-airplane me-1"></i><?= htmlspecialchars($f['aircraft']) ?></div>
              </div>
              <div style="text-align:right">
                <div class="price-badge mb-1">Eco $<?= number_format($f['economy_price'],0) ?></div><br>
                <div class="price-badge biz">Biz $<?= number_format($f['business_price'],0) ?></div>
              </div>
            </div>
          </div>
        </a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ── FEATURES ── -->
<section class="features-section">
  <div class="container">
    <div class="text-center mb-5">
      <div class="section-tag">Why SkyWave</div>
      <div class="section-title">Everything You Need</div>
      <div class="section-sub">A complete flight reservation experience from search to boarding</div>
    </div>
    <div class="row g-4">
      <?php $features = [
        ['bi-lightning-charge-fill','#e8f1ff','#1e6fff','Instant Booking','Book any flight in under 2 minutes with real-time availability.'],
        ['bi-shield-check-fill','#d1fae5','#10b981','Secure Payments','Your transactions are fully encrypted and protected.'],
        ['bi-geo-alt-fill','#fef3c7','#f59e0b','200+ Destinations','Fly anywhere in the world with our global network.'],
        ['bi-headset','#ede9fe','#7c3aed','24/7 Support','Our team is always available to help you anytime.'],
        ['bi-ticket-perforated-fill','#e0f2fe','#0284c7','Easy Check-In','Online check-in opens 24 hours before departure.'],
        ['bi-star-fill','#fce7f3','#db2777','Best Prices','We guarantee the lowest fares on every route.'],
      ]; ?>
      <?php foreach($features as [$icon,$bg,$color,$title,$desc]): ?>
      <div class="col-md-4 col-sm-6">
        <div class="feature-box">
          <div class="feature-icon" style="background:<?=$bg?>;color:<?=$color?>">
            <i class="bi <?=$icon?>"></i>
          </div>
          <h5 style="font-family:'Bebas Neue',sans-serif;font-size:1.2rem;letter-spacing:.05em;color:#0a1628;margin-bottom:.4rem"><?=$title?></h5>
          <p style="color:#64748b;font-size:.875rem;line-height:1.6;margin:0"><?=$desc?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ── WHY US ── -->
<section class="why-section">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-5">
        <div class="section-tag" style="color:#f59e0b">How It Works</div>
        <h2 style="font-family:'Bebas Neue',sans-serif;font-size:3rem;color:#fff;letter-spacing:.04em;margin-bottom:.75rem">
          BOOK IN 4<br>SIMPLE STEPS
        </h2>
        <p style="color:rgba(255,255,255,.5);font-size:.95rem;line-height:1.7">
          From searching to boarding — our streamlined process makes travel booking effortless.
        </p>
      </div>
      <div class="col-lg-7">
        <?php $steps=[
          ['Create an account','Register for free and set up your passenger profile in seconds.'],
          ['Search available flights','Enter your origin, destination and date to see all available flights.'],
          ['Select & pay','Choose your seat class, fill in passenger details and complete payment.'],
          ['Check in & fly','Use your booking reference to check in and head to the gate.'],
        ]; ?>
        <?php foreach($steps as $i=>[$title,$desc]): ?>
        <div class="why-item">
          <div class="why-num">0<?=$i+1?></div>
          <div>
            <div class="why-title"><?=$title?></div>
            <div class="why-desc"><?=$desc?></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- ── CTA ── -->
<?php if(!isLoggedIn()): ?>
<section class="cta-section">
  <div class="container">
    <div class="cta-title">READY TO TAKE OFF?</div>
    <p style="color:rgba(255,255,255,.65);font-size:1.05rem;margin-bottom:2rem;max-width:400px;margin-left:auto;margin-right:auto">
      Create your free account and start booking flights in minutes.
    </p>
    <a href="auth/register.php" class="btn-cta">
      <i class="bi bi-person-plus"></i> Get Started — It's Free
    </a>
  </div>
</section>
<?php endif; ?>

<!-- ── FOOTER ── -->
<footer class="footer">
  <div class="container">
    <div class="row g-4 mb-4">
      <div class="col-md-4">
        <div class="footer-brand"><i class="bi bi-airplane-fill"></i> SkyWave</div>
        <p style="font-size:.875rem;line-height:1.7;color:rgba(255,255,255,.45);max-width:260px">
          Your journey begins with us. Safe, reliable, and always on time.
        </p>
        <div class="footer-social mt-3">
          <a href="#"><i class="bi bi-twitter-x"></i></a>
          <a href="#"><i class="bi bi-facebook"></i></a>
          <a href="#"><i class="bi bi-instagram"></i></a>
          <a href="#"><i class="bi bi-linkedin"></i></a>
        </div>
      </div>
      <div class="col-md-2">
        <div class="footer-h">Company</div>
        <a href="#" class="footer-link">About Us</a>
        <a href="#" class="footer-link">Careers</a>
        <a href="#" class="footer-link">Press</a>
      </div>
      <div class="col-md-2">
        <div class="footer-h">Support</div>
        <a href="#" class="footer-link">Help Center</a>
        <a href="#" class="footer-link">Contact Us</a>
        <a href="#" class="footer-link">Baggage Info</a>
      </div>
      <div class="col-md-4">
        <div class="footer-h">Quick Access</div>
        <a href="passenger/search_flights.php" class="footer-link"><i class="bi bi-search me-2"></i>Search Flights</a>
        <a href="auth/login.php"    class="footer-link"><i class="bi bi-box-arrow-in-right me-2"></i>Sign In</a>
        <a href="auth/register.php" class="footer-link"><i class="bi bi-person-plus me-2"></i>Register</a>
        <div style="margin-top:1rem;padding:.75rem;background:rgba(255,255,255,.04);border-radius:10px;border:1px solid rgba(255,255,255,.07)">
          <div style="font-size:.7rem;color:rgba(255,255,255,.35);text-transform:uppercase;letter-spacing:.1em;margin-bottom:.4rem">Contact</div>
          <div style="font-size:.82rem;color:rgba(255,255,255,.5)"><i class="bi bi-envelope me-2" style="color:#f59e0b"></i>support@skywave.com</div>
          <div style="font-size:.82rem;color:rgba(255,255,255,.5);margin-top:3px"><i class="bi bi-telephone me-2" style="color:#f59e0b"></i>+1 (800) SKY-WAVE</div>
        </div>
      </div>
    </div>
    <hr style="border-color:rgba(255,255,255,.08);margin:1.5rem 0">
    <div class="d-flex justify-content-between flex-wrap gap-2">
      <p style="font-size:.78rem;color:rgba(255,255,255,.25);margin:0">© <?= date('Y') ?> SkyWave Airlines. All rights reserved.</p>
      <p style="font-size:.78rem;color:rgba(255,255,255,.25);margin:0">DBMS Project — 4th Semester</p>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
