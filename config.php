<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "asset_tracker";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Start session
session_start();

// Check if user is logged in
function checkAuth() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: index.php");
        exit();
    }
}

// Check user role
function checkRole($allowed_roles) {
    if (!in_array($_SESSION['designation'], $allowed_roles)) {
        header("Location: dashboard.php");
        exit();
    }
}
?>