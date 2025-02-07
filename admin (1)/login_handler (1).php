<?php
session_start(); // Start session at the beginning

include 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $query->bind_param("s", $username);
    $query->execute();
    $result = $query->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        if (password_verify($password, $row['password'])) {
            // Set session variables
            $_SESSION['username'] = $row['username'];
            $_SESSION['user_id'] = $row['id']; // Assuming 'id' is the primary key in 'users' table
            echo "Login successful! Welcome, " . $_SESSION['username'];
            header("refresh:2;url=menu.php");
        } else {
            echo "Invalid password.";
        }
    } else {
        echo "Invalid username.";
    }

    $query->close();
}
?>
