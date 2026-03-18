<?php
require_once '../config/db.php';
if(isLoggedIn()) {
    redirect('/flight_reservation/' . $_SESSION['role'] . '/dashboard.php');
}
$error = '';
if($_SERVER['REQUEST_METHOD']==='POST') {
    $email = $conn->real_escape_string(trim($_POST['email']??''));
    $pass  = $_POST['password']??'';
    $user  = $conn->query("SELECT * FROM users WHERE email='$email'")->fetch_assoc();
    if($user && password_verify($pass, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name']    = $user['name'];
        $_SESSION['email']   = $user['email'];
        $_SESSION['role']    = $user['role'];
        redirect('/flight_reservation/' . $user['role'] . '/dashboard.php');
    } else {
        $error = 'Invalid email or password. Please try again.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign In — SkyWave</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'DM Sans',sans-serif;min-height:100vh;background:#f1f5f9;display:flex}
.page-wrap{display:flex;width:100%;min-height:100vh}
.left-panel{flex:1;background:linear-gradient(160deg,#0a1628 0%,#0f2044 50%,#0e2d6b 100%);display:flex;flex-direction:column;justify-content:space-between;padding:3rem;position:relative;overflow:hidden}
.left-panel::before{content:'';position:absolute;bottom:-100px;right:-100px;width:500px;height:500px;background:radial-gradient(circle,rgba(30,111,255,.15) 0%,transparent 70%);border-radius:50%}
.left-panel::after{content:'✈';position:absolute;right:5%;top:50%;transform:translateY(-50%);font-size:22rem;color:rgba(255,255,255,.03);pointer-events:none}
.brand{font-family:'Bebas Neue',sans-serif;font-size:2rem;color:#fff;letter-spacing:.1em;display:flex;align-items:center;gap:9px;text-decoration:none}
.brand i{color:#f59e0b}
.left-headline{font-family:'Bebas Neue',sans-serif;font-size:clamp(2.8rem,5vw,4.5rem);color:#fff;line-height:.95;letter-spacing:.04em;margin-bottom:1rem}
.accent{color:#f59e0b}
.left-sub{color:rgba(255,255,255,.55);font-size:.95rem;line-height:1.7;max-width:340px}
.left-stats{display:flex;gap:2rem;margin-top:2rem}
.lstat-val{font-family:'Bebas Neue',sans-serif;font-size:2rem;color:#f59e0b;line-height:1}
.lstat-lbl{font-size:.68rem;color:rgba(255,255,255,.4);text-transform:uppercase;letter-spacing:.1em;font-weight:600}
.left-footer{font-size:.75rem;color:rgba(255,255,255,.22)}
.right-panel{width:460px;background:#fff;display:flex;flex-direction:column;justify-content:center;padding:3rem 2.75rem;box-shadow:-8px 0 40px rgba(0,0,0,.08);flex-shrink:0}
.form-title{font-family:'Bebas Neue',sans-serif;font-size:2.1rem;color:#0a1628;letter-spacing:.04em;margin-bottom:.25rem}
.form-sub{color:#94a3b8;font-size:.875rem;margin-bottom:1.75rem}
.form-label2{font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:#64748b;margin-bottom:5px;display:block}
.form-control2{border:1.5px solid #e2e8f0;border-radius:9px;padding:.65rem 1rem;font-family:'DM Sans',sans-serif;font-size:.9rem;width:100%;transition:all .2s;background:#fff;color:#0a1628}
.form-control2:focus{outline:none;border-color:#1e6fff;box-shadow:0 0 0 3px rgba(30,111,255,.1)}
.input-wrap{position:relative}
.toggle-pw{position:absolute;right:.9rem;top:50%;transform:translateY(-50%);color:#94a3b8;cursor:pointer;background:none;border:none;padding:0;font-size:1rem;display:flex;align-items:center}
.btn-submit{background:linear-gradient(135deg,#1e6fff,#1558d4);color:#fff;border:none;border-radius:9px;padding:.75rem;width:100%;font-weight:700;font-size:.95rem;cursor:pointer;transition:all .2s;display:flex;align-items:center;justify-content:center;gap:8px;margin-top:.25rem}
.btn-submit:hover{transform:translateY(-1px);box-shadow:0 4px 16px rgba(30,111,255,.4)}
.divider{display:flex;align-items:center;gap:.75rem;margin:1.1rem 0;color:#94a3b8;font-size:.75rem;font-weight:600;text-transform:uppercase;letter-spacing:.07em}
.divider::before,.divider::after{content:'';flex:1;height:1px;background:#e2e8f0}
.creds-box{background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:.9rem 1rem}
.cred-row{display:flex;align-items:center;gap:.5rem;padding:.35rem .5rem;border-radius:7px;cursor:pointer;transition:background .15s;font-size:.78rem}
.cred-row:hover{background:#e8f1ff}
.cred-role{width:70px;color:#94a3b8;font-weight:600;font-size:.72rem;text-transform:uppercase;letter-spacing:.06em}
.cred-email{flex:1;color:#475569;font-family:monospace;font-size:.8rem}
.cred-pw{color:#1e6fff;font-family:monospace;font-weight:700;font-size:.8rem}
.error-box{background:#fee2e2;border:1px solid #fecaca;border-radius:9px;padding:.72rem 1rem;color:#991b1b;font-size:.875rem;display:flex;align-items:center;gap:.5rem;margin-bottom:1rem}
@media(max-width:767px){.left-panel{display:none!important}.right-panel{width:100%;padding:2rem 1.5rem}}
</style>
</head>
<body>
<div class="page-wrap">
  <!-- Left Panel -->
  <div class="left-panel d-none d-md-flex flex-column">
    <a href="/flight_reservation/index.php" class="brand"><i class="bi bi-airplane-fill"></i> SkyWave</a>
    <div>
      <h2 class="left-headline">YOUR<br>JOURNEY<br>STARTS<br><span class="accent">HERE.</span></h2>
      <p class="left-sub">Book flights to 200+ destinations worldwide. Fast, simple, and always the best price.</p>
      <div class="left-stats">
        <div><div class="lstat-val">200+</div><div class="lstat-lbl">Destinations</div></div>
        <div><div class="lstat-val">99%</div><div class="lstat-lbl">On Time</div></div>
        <div><div class="lstat-val">24/7</div><div class="lstat-lbl">Support</div></div>
      </div>
    </div>
    <div class="left-footer">© <?= date('Y') ?> SkyWave Airlines · DBMS Project</div>
  </div>

  <!-- Right Form -->
  <div class="right-panel">
    <h2 class="form-title">Welcome Back ✈️</h2>
    <p class="form-sub">Sign in to manage your bookings and flights</p>

    <?php if($error): ?>
    <div class="error-box"><i class="bi bi-exclamation-circle-fill"></i><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
      <div style="margin-bottom:1rem">
        <label class="form-label2">Email Address</label>
        <input type="email" name="email" class="form-control2"
               placeholder="you@example.com"
               value="<?= htmlspecialchars($_POST['email']??'') ?>" required autofocus>
      </div>
      <div style="margin-bottom:1.1rem">
        <label class="form-label2">Password</label>
        <div class="input-wrap">
          <input type="password" name="password" id="pw" class="form-control2"
                 placeholder="Enter your password" required
                 style="padding-right:2.75rem">
          <button type="button" class="toggle-pw" onclick="
            var p=document.getElementById('pw');
            p.type=p.type==='password'?'text':'password';
            this.innerHTML=p.type==='text'?'<i class=\'bi bi-eye-slash\'></i>':'<i class=\'bi bi-eye\'></i>'">
            <i class="bi bi-eye"></i>
          </button>
        </div>
      </div>
      <button type="submit" class="btn-submit">
        <i class="bi bi-box-arrow-in-right"></i> Sign In
      </button>
    </form>

    <div class="divider">Demo Credentials</div>

    <div class="creds-box">
      <div style="font-size:.68rem;color:#94a3b8;font-weight:700;text-transform:uppercase;letter-spacing:.08em;margin-bottom:.5rem;padding:0 .5rem">Click any row to auto-fill</div>
      <?php $creds=[
        ['Admin',     'admin@flightres.com','admin123'],
        ['Staff',     'staff@flightres.com','staff123'],
        ['Passenger', 'james@email.com',    'pass123'],
      ]; ?>
      <?php foreach($creds as [$role,$email,$pw]): ?>
      <div class="cred-row"
           onclick="document.querySelector('[name=email]').value='<?=$email?>';document.querySelector('[name=password]').value='<?=$pw?>'">
        <span class="cred-role"><?=$role?></span>
        <span class="cred-email"><?=$email?></span>
        <span class="cred-pw"><?=$pw?></span>
      </div>
      <?php endforeach; ?>
    </div>

    <p style="text-align:center;font-size:.875rem;color:#94a3b8;margin-top:1.5rem;margin-bottom:0">
      No account? <a href="register.php" style="color:#1e6fff;font-weight:600">Register free →</a>
    </p>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
