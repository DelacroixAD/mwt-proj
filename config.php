<?php
$host = "127.0.0.1"; // Changed from localhost to 127.0.0.1
$username = "root";
$password = ""; // Keep this completely empty!
$dbname = "productivity_db";

// Create connection (Make sure we removed the 3307 port from the end!)
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
