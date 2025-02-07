<?php
$host = "sql309.infinityfree.com"; // Replace with your MySQL Hostname from InfinityFree
$username = "if0_37865541";  // Replace with your MySQL Username
$password = "jFKgkPFO3wRhk8Q"; // Replace with your MySQL Password
$dbname = "if0_37865541_cashier_db"; // Replace with your Database Name

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
