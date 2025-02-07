<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db_connection.php';

$username = 'admin'; // Replace 'admin' with the username you're testing

echo "Testing for username: $username<br>";

$query = $conn->prepare("SELECT * FROM users WHERE username = ?");
if (!$query) {
    die("Query preparation failed: " . $conn->error);
}

$query->bind_param("s", $username);
if (!$query->execute()) {
    die("Query execution failed: " . $query->error);
}

$result = $query->get_result();
if ($result->num_rows > 0) {
    echo "User found in the database!";
} else {
    echo "User not found in the database.";
}

$query->close();
?>
