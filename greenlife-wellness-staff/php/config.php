<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Turn on MySQLi exceptions for easier error handling
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);



$servername = "localhost";
$username = "root";
$password = "";
$dbname = "greenlife_wellness";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Set proper charset
$conn->set_charset('utf8mb4');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if user is logged in for admin pages
function checkAdminAuth() {
    if (!isset($_SESSION['admin_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
        header('Location: ../admin/login.php');
        exit;
    }
}

// Check if user is logged in for therapist pages
function checkTherapistAuth() {
    if (!isset($_SESSION['therapist_id']) || ($_SESSION['role'] ?? '') !== 'therapist') {
        header('Location: ../therapist/login.php');
        exit;
    }
}

// Log action to audit logs
function logAction($action, $details = null) {
    global $conn;
    $user_id = $_SESSION['user_id'] ?? null;
    $ip = $_SERVER['REMOTE_ADDR'] ?? null;
    
    $stmt = $conn->prepare("INSERT INTO audit_logs (user_id, action, details, ip_address) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $user_id, $action, $details, $ip);
    $stmt->execute();
}
?>