<?php
require_once __DIR__ . '/error_handler.php'; // Adjust path if needed

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "greenlife_wellness";

$conn = new mysqli($servername, $username, $password, $dbname);

// Set proper charset
$conn->set_charset('utf8mb4');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>