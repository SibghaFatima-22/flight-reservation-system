<?php
require_once '../config/db.php';
if(isLoggedIn()) redirect('/flight_reservation/' . $_SESSION['role'] . '/dashboard.php');
$error = $success = '';
if($_SERVER['REQUEST_METHOD']==='POST') {
    $name  = $conn->real_escape_string(trim($_POST['name']??''));
    $email = $conn->real_escape_string(trim($_POST['email']??''));
    $phone = $conn->real_escape_string(trim($_POST['phone']??''));
    $pass  = $_POST['password']??'';
    $pass2 = $_POST['password2']??'';
    if(empty($name)||empty($email)||empty($pass)) {
        $error = 'Name, email and password are required.';
    } elseif(strlen($pass)<6) {
        $error = 'Password must be at least 6 characters.';
    } elseif($pass !== $pass2) {
        $error = 'Passwords do not match.';
    } elseif($conn->query("SELECT id FROM users WHERE email='$email'")->num_rows > 0) {
        $error = 'An account with this email already exists.';
    } else {
        $hash = password_hash($pass, PASSWORD_BCRYPT);
        $conn->query("INSERT INTO users (name,email,password,phone,role) VALUES ('$name','$email','$hash','$phone','passenger')");
        redirect('/flight_reservation/auth/login.php?registered=1');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Create Account — SkyWave</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'DM Sans',sans-serif;min-height:100vh;background:#f1f5f9;display:flex}
.page-wrap{display:flex;width:100%;min-height:100vh}
.left-panel{flex:1;background:linear-gradient(160deg,#0a1628 0%,#0f2044 50%,#0e2d6b 100%);display:flex;flex-direction:column;justify-content:space-between;padding:3rem;position:relative;overflow:hidden}
.left-panel::before{content:'';position:absolute;bottom:-100px;right:-100px;width:500px;height:500px;background:radial-gradient(circle,rgba(30,111,255,.15) 0%,transparent 70%);border-radius:50%}
.brand{font-family:'Bebas Neue',sans-serif;font-size:2rem;color:#fff;letter-spacing:.1em;display:flex;align-items:center;gap:9px;text-decoration:none}
.brand i{color:#f59e0b}
.left-headline{font-family:'Bebas Neue',sans-serif;font-size:clamp(2.5rem,4.5vw,4rem);color:#fff;line-height:.95;letter-spacing:.04em;margin-bottom:1rem}
.accent{color:#f59e0b}
.left-sub{color:rgba(255,255,255,.55);font-size:.92rem;line-height:1.7;max-width:320px}
.perks{margin-top:1.5rem;display:flex;flex-direction:column;gap:.65rem}
.perk{display:flex;align-items:center;gap:.75rem;color:rgba(255,255,255,.7);font-size:.875rem}
.perk-dot{width:28px;height:28px;border-radius:8px;background:rgba(245,158,11,.2);color:#f59e0b;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:.85rem}
.left-footer{font-size:.75rem;color:rgba(255,255,255,.22)}
.right-panel{width:500px;background:#fff;display:flex;flex-direction:column;justify-content:center;padding:3rem 2.75rem;box-shadow:-8px 0 40px rgba(0,0,0,.08);flex-shrink:0;overflow-y:auto}
.form-title{font-family:'Bebas Neue',sans-serif;font-size:2.1rem;color:#0a1628;letter-spacing:.04em;margin-bottom:.25rem}
.form-sub{color:#94a3b8;font-size:.875rem;margin-bottom:1.5rem}
.form-label2{font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:#64748b;margin-bottom:5px;display:block}
.form-control2{border:1.5px solid #e2e8f0;border-radius:9px;padding:.62rem 1rem;font-family:'DM Sans',sans-serif;font-size:.9rem;width:100%;transition:all .2s;background:#fff;color:#0a1628}
.form-control2:focus{outline:none;border-color:#1e6fff;box-shadow:0 0 0 3px rgba(30,111,255,.1)}
.btn-submit{background:linear-gradient(135deg,#1e6fff,#1558d4);color:#fff;border:none;border-radius:9px;padding:.75rem;width:100%;font-weight:700;font-size:.95rem;cursor:pointer;transition:all .2s;display:flex;align-items:center;justify-content:center;gap:8px}
.btn-submit:hover{transform:translateY(-1px);box-shadow:0 4px 16px rgba(30,111,255,.4)}
.pw-strength{height:4px;border-radius:2px;margin-top:5px;transition:all .3s;background:#e2e8f0}
.pw-strength-label{font-size:.7rem;color:#94a3b8;margin-top:3px}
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
      <h2 class="left-headline">JOIN THE<br>WORLD OF<br>SEAMLESS<br><span class="accent">TRAVEL.</span></h2>
      <p class="left-sub">Create your free account and start booking flights in minutes.</p>
      <div class="perks">
        <div class="perk"><div class="perk-dot"><i class="bi bi-lightning-charge-fill"></i></div>Book flights in under 2 minutes</div>
        <div class="perk"><div class="perk-dot"><i class="bi bi-shield-check-fill"></i></div>Secure & encrypted payments</div>
        <div class="perk"><div class="perk-dot"><i class="bi bi-ticket-perforated-fill"></i></div>Manage all bookings in one place</div>
        <div class="perk"><div class="perk-dot"><i class="bi bi-headset"></i></div>24/7 customer support</div>
      </div>
    </div>
    <div class="left-footer">© <?= date('Y') ?> SkyWave Airlines · DBMS Project</div>
  </div>

  <!-- Right Form -->
  <div class="right-panel">
    <h2 class="form-title">Create Account 🚀</h2>
    <p class="form-sub">Fill in your details to get started for free</p>

    <?php if($error): ?>
    <div class="error-box"><i class="bi bi-exclamation-circle-fill"></i><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="row g-3">
        <div class="col-12">
          <label class="form-label2">Full Name *</label>
          <input type="text" name="name" class="form-control2"
                 placeholder="Your full name"
                 value="<?= htmlspecialchars($_POST['name']??'') ?>" required autofocus>
        </div>
        <div class="col-12">
          <label class="form-label2">Email Address *</label>
          <input type="email" name="email" class="form-control2"
                 placeholder="you@example.com"
                 value="<?= htmlspecialchars($_POST['email']??'') ?>" required>
        </div>
        <div class="col-12">
          <label class="form-label2">Phone Number</label>
          <input type="text" name="phone" class="form-control2"
                 placeholder="+1 (555) 000-0000"
                 value="<?= htmlspecialchars($_POST['phone']??'') ?>">
        </div>
        <div class="col-md-6">
          <label class="form-label2">Password *</label>
          <input type="password" name="password" id="pw" class="form-control2"
                 placeholder="Min. 6 characters" required
                 oninput="updateStrength(this.value)">
          <div class="pw-strength" id="pwbar"></div>
          <div class="pw-strength-label" id="pwlabel"></div>
        </div>
        <div class="col-md-6">
          <label class="form-label2">Confirm Password *</label>
          <input type="password" name="password2" id="pw2" class="form-control2"
                 placeholder="Repeat password" required
                 oninput="checkMatch()">
          <div style="font-size:.7rem;margin-top:3px" id="matchlabel"></div>
        </div>
      </div>

      <button type="submit" class="btn-submit mt-3">
        <i class="bi bi-person-plus-fill"></i> Create My Account
      </button>
    </form>

    <p style="text-align:center;font-size:.875rem;color:#94a3b8;margin-top:1.25rem;margin-bottom:0">
      Already have an account? <a href="login.php" style="color:#1e6fff;font-weight:600">Sign in →</a>
    </p>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function updateStrength(v){
    var bar=document.getElementById('pwbar'),lbl=document.getElementById('pwlabel');
    var s=0;
    if(v.length>=6) s++;
    if(v.length>=10) s++;
    if(/[A-Z]/.test(v)) s++;
    if(/[0-9]/.test(v)) s++;
    if(/[^A-Za-z0-9]/.test(v)) s++;
    var colors=['#e2e8f0','#ef4444','#f59e0b','#f59e0b','#10b981','#10b981'];
    var labels=['','Weak','Fair','Good','Strong','Very Strong'];
    bar.style.background=colors[s];
    bar.style.width=(s*20)+'%';
    lbl.textContent=labels[s];
    lbl.style.color=colors[s];
}
function checkMatch(){
    var pw=document.getElementById('pw').value;
    var pw2=document.getElementById('pw2').value;
    var lbl=document.getElementById('matchlabel');
    if(!pw2) { lbl.textContent=''; return; }
    if(pw===pw2) { lbl.textContent='✓ Passwords match'; lbl.style.color='#10b981'; }
    else { lbl.textContent='✗ Passwords do not match'; lbl.style.color='#ef4444'; }
}
</script>
</body>
</html>
