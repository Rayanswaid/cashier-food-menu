<?php
include 'db_connection.php';

if (isset($_GET['token'])) {
    $token = $_GET['token'];

    // Debug: Output the token received
    echo "Token received: " . htmlspecialchars($token) . "<br>";

    $query = $conn->prepare("SELECT * FROM users WHERE verification_token = ?");
    if (!$query) {
        die("Error preparing statement: " . $conn->error);
    }

    $query->bind_param("s", $token);
    $query->execute();
    $result = $query->get_result();

    if ($result->num_rows > 0) {
        $update_query = $conn->prepare("UPDATE users SET is_verified = 1 WHERE verification_token = ?");
        $update_query->bind_param("s", $token);
        $update_query->execute();

        echo "Email verified successfully!";
    } else {
        echo "Invalid or expired token.";
    }
} else {
    echo "No token provided.";
}
?>
