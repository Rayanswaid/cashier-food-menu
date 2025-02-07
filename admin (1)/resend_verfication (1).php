<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';

    if (empty($email)) {
        die("Email is required.");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email format.");
    }

    // Check if the email exists
    $query = $conn->prepare("SELECT * FROM users WHERE email = ? AND is_verified = 0");
    if (!$query) {
        die("Error preparing statement: " . $conn->error);
    }

    $query->bind_param("s", $email);
    if (!$query->execute()) {
        die("Error executing query: " . $query->error);
    }

    $result = $query->get_result();
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $verification_token = $user['verification_token'];

        // Resend email
        $verification_link = "https://yourdomain.com/verify_email.php?token=" . $verification_token;
        $subject = "Resend Verification Email";
        $message = "Please verify your email using this link: " . $verification_link;
        $headers = "From: no-reply@yourdomain.com";

        if (mail($email, $subject, $message, $headers)) {
            echo "Verification email has been resent. Please check your inbox.";
        } else {
            echo "Failed to send email.";
        }
    } else {
        echo "Email not found or already verified.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resend Verification Email</title>
</head>
<body>
    <h1>Resend Verification Email</h1>
    <form action="resend_verification.php" method="POST">
        <label for="email">Enter your email:</label>
        <input type="email" name="email" id="email" required><br>
        <button type="submit">Resend Email</button>
    </form>
</body>
</html>
