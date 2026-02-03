<?php
// Database Configuration
$host = "localhost";
$username = "root";
$password = "";
$database = "billing_db";

// Database Connection
$conn = mysqli_connect($host, $username, $password, $database);

// Connection Check
if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

// Set Character Set
mysqli_set_charset($conn, "utf8");
?>