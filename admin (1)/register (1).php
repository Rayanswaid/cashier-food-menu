<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Debug: Check if the form is submitted
    echo "Form submitted successfully.<br>";
    echo "Raw POST Data: ";
    print_r($_POST);
    echo "<br>";

    // Retrieve and sanitize form inputs
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';
    $confirm_password = isset($_POST['confirm_password']) ? trim($_POST['confirm_password']) : '';

    // Debug: Check if the fields are populated
    echo "Username: " . htmlspecialchars($username) . "<br>";
    echo "Email: " . htmlspecialchars($email) . "<br>";
    echo "Password: " . htmlspecialchars($password) . "<br>";
    echo "Confirm Password: " . htmlspecialchars($confirm_password) . "<br>";

    // Validate input
    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        die("All fields are required.");
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email format.");
    }
    if ($password !== $confirm_password) {
        die("Passwords do not match.");
    }

    // Check if username or email already exists
    $check_query = $conn->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
    if (!$check_query) {
        die("Error preparing check query: " . $conn->error);
    }

    $check_query->bind_param("ss", $username, $email);
    if (!$check_query->execute()) {
        die("Error executing check query: " . $check_query->error);
    }

    $check_result = $check_query->get_result();
    if ($check_result->num_rows > 0) {
        die("Username or email already exists.");
    }

    // Generate a verification token and hash the password
    $verification_token = bin2hex(random_bytes(16));
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Debug: Ensure token is generated
    echo "Generated verification token: " . htmlspecialchars($verification_token) . "<br>";

    // Insert the user into the database
    $insert_query = $conn->prepare("INSERT INTO users (username, email, password, verification_token) VALUES (?, ?, ?, ?)");
    if (!$insert_query) {
        die("Error preparing insert statement: " . $conn->error);
    }

    $insert_query->bind_param("ssss", $username, $email, $hashed_password, $verification_token);
    if (!$insert_query->execute()) {
        die("Error executing insert statement: " . $insert_query->error);
    }

    // Debug: Confirm insertion
    echo "User inserted successfully with token: " . htmlspecialchars($verification_token) . "<br>";
    echo "Registration successful! Please check your email to verify your account.";
    
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
</head>
<body>
    <h1>Register</h1>
    <form action="register.php" method="POST">
        <label for="username">Username:</label>
        <input type="text" name="username" id="username" required><br>

        <label for="email">Email:</label>
        <input type="email" name="email" id="email" required><br>

        <label for="password">Password:</label>
        <input type="password" name="password" id="password" required><br>

        <label for="confirm_password">Confirm Password:</label>
        <input type="password" name="confirm_password" id="confirm_password" required><br>

        <button type="submit">Register</button>
    </form>

    <a href="login.php">Already have an account? Login here</a>
    <a href="resend_verification.php">Resend Verification Email</a>

</body>
</html>
