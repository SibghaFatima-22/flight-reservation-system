<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'flight_reservation');

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("
    <div style='font-family:sans-serif;padding:40px;background:#fee2e2;border:1px solid #f87171;border-radius:8px;margin:40px auto;max-width:500px;'>
        <h2 style='color:#dc2626;'>⚠️ Database Connection Failed</h2>
        <p><strong>Error:</strong> " . $conn->connect_error . "</p>
        <p>Please make sure XAMPP is running and the database <strong>flight_reservation</strong> exists.</p>
    </div>");
}

// Set charset
$conn->set_charset("utf8mb4");

// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Helper: Redirect
function redirect($url) {
    header("Location: $url");
    exit();
}

// Helper: Check if logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Helper: Require login
function requireLogin() {
    if (!isLoggedIn()) {
        redirect('/flight_reservation/auth/login.php');
    }
}

// Helper: Require role
function requireRole($role) {
    requireLogin();
    if ($_SESSION['role'] !== $role) {
        redirect('/flight_reservation/auth/login.php');
    }
}

// Helper: Sanitize input
function sanitize($conn, $data) {
    return $conn->real_escape_string(htmlspecialchars(trim($data)));
}

// Helper: Generate booking reference
function generateBookingRef() {
    return 'FR-' . strtoupper(substr(md5(uniqid(rand(), true)), 0, 8));
}
?>
