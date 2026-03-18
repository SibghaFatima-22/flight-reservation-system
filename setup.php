<?php
/**
 * SkyWave — Setup Helper
 * Visit: http://localhost/flight_reservation/setup.php
 * This file sets correct bcrypt passwords for all seed users.
 * DELETE this file after setup is complete!
 */
require_once 'config/db.php';

$messages = [];
$errors   = [];

// ── Set passwords ─────────────────────────────────────────
$updates = [
    ['admin@flightres.com', 'admin123'],
    ['staff@flightres.com', 'staff123'],
    ['james@email.com',     'pass123' ],
    ['aisha@email.com',     'pass123' ],
    ['carlos@email.com',    'pass123' ],
];

foreach ($updates as [$email, $plainPassword]) {
    $hash = password_hash($plainPassword, PASSWORD_BCRYPT);
    $stmt = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
    $stmt->bind_param("ss", $hash, $email);
    if ($stmt->execute() && $stmt->affected_rows > 0) {
        $messages[] = "✅ Password set for <strong>$email</strong> → <code>$plainPassword</code>";
    } else {
        $errors[] = "⚠️ Could not update <strong>$email</strong> — user may not exist yet. Import the SQL first!";
    }
    $stmt->close();
}

// ── Check tables exist ────────────────────────────────────
$tables = ['users','flights','seats','bookings','passengers','booking_seats','payments'];
$tablesOk = true;
foreach ($tables as $table) {
    $res = $conn->query("SHOW TABLES LIKE '$table'");
    if ($res->num_rows === 0) {
        $errors[]  = "❌ Table <strong>$table</strong> is missing — import flight_reservation.sql first!";
        $tablesOk  = false;
    }
}

// ── Count rows ─────────────────────────────────────────────
$userCount    = $conn->query("SELECT COUNT(*) as c FROM users")->fetch_assoc()['c']    ?? 0;
$flightCount  = $conn->query("SELECT COUNT(*) as c FROM flights")->fetch_assoc()['c']  ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkyWave Setup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'DM Sans', sans-serif; background: #f1f5f9; }
        .setup-card { max-width: 640px; margin: 60px auto; background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 8px 40px rgba(0,0,0,.12); }
        .setup-header { background: linear-gradient(135deg, #0a1628, #1a3060); color: #fff; padding: 2rem; }
        .setup-header h1 { font-size: 1.8rem; margin: 0; font-weight: 700; }
        .setup-body { padding: 2rem; }
        .cred-table td, .cred-table th { padding: .5rem .75rem; font-size: .9rem; }
        .cred-table th { background: #0a1628; color: #fff; }
    </style>
</head>
<body>
<div class="setup-card">
    <div class="setup-header">
        <h1>✈️ SkyWave — Setup Helper</h1>
        <p class="mb-0 opacity-75">Database initialization & password setup</p>
    </div>
    <div class="setup-body">

        <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $e): ?><div><?= $e ?></div><?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if (!empty($messages)): ?>
        <div class="alert alert-success">
            <?php foreach ($messages as $m): ?><div><?= $m ?></div><?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- DB Status -->
        <h6 class="fw-700 mb-3">Database Status</h6>
        <div class="row g-3 mb-4">
            <div class="col-4">
                <div class="text-center p-3 rounded-3 bg-light">
                    <div style="font-size:2rem;font-weight:700;color:#0a1628"><?= $userCount ?></div>
                    <div class="text-muted small">Users</div>
                </div>
            </div>
            <div class="col-4">
                <div class="text-center p-3 rounded-3 bg-light">
                    <div style="font-size:2rem;font-weight:700;color:#0a1628"><?= $flightCount ?></div>
                    <div class="text-muted small">Flights</div>
                </div>
            </div>
            <div class="col-4">
                <div class="text-center p-3 rounded-3 bg-light">
                    <div style="font-size:2rem;font-weight:700;color:<?= $tablesOk ? '#10b981' : '#ef4444' ?>">
                        <?= $tablesOk ? '7/7' : 'ERR' ?>
                    </div>
                    <div class="text-muted small">Tables</div>
                </div>
            </div>
        </div>

        <!-- Credentials -->
        <h6 class="fw-700 mb-3">Login Credentials</h6>
        <table class="table cred-table rounded overflow-hidden border mb-4">
            <thead>
                <tr>
                    <th>Role</th><th>Email</th><th>Password</th>
                </tr>
            </thead>
            <tbody>
                <tr><td><span class="badge bg-danger">Admin</span></td>     <td>admin@flightres.com</td><td><code>admin123</code></td></tr>
                <tr><td><span class="badge bg-primary">Staff</span></td>     <td>staff@flightres.com</td><td><code>staff123</code></td></tr>
                <tr><td><span class="badge bg-success">Passenger</span></td> <td>james@email.com</td>    <td><code>pass123</code></td></tr>
                <tr><td><span class="badge bg-success">Passenger</span></td> <td>aisha@email.com</td>    <td><code>pass123</code></td></tr>
                <tr><td><span class="badge bg-success">Passenger</span></td> <td>carlos@email.com</td>   <td><code>pass123</code></td></tr>
            </tbody>
        </table>

        <!-- Next steps -->
        <div class="d-grid gap-2">
            <a href="auth/login.php" class="btn btn-primary btn-lg">
                🚀 Go to Login Page
            </a>
            <a href="index.php" class="btn btn-outline-secondary">
                🏠 Go to Home Page
            </a>
        </div>

        <div class="alert alert-warning mt-3 small">
            <strong>⚠️ Security:</strong> Delete or rename <code>setup.php</code> after you're done testing!
        </div>
    </div>
</div>
</body>
</html>
