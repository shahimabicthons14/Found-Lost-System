<?php
session_start();

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'found_lost_db');

// Create connection
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset
mysqli_set_charset($conn, "utf8");

// Admin credentials
$admin_username = 'admin';
$admin_password = 'admin123'; // Default password

// Function to check admin login
function isAdminLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

// Simple authentication (for demo purposes)
function authenticateAdmin($username, $password) {
    global $admin_username, $admin_password;
    return $username === $admin_username && $password === $admin_password;
}
?>