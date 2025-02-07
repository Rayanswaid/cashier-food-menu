<?php
session_start();
include 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';

    // Check if fields are empty
    if (empty($username) || empty($password)) {
        $error = "Please fill out all fields.";
    } else {
        // Check if username exists
        $query = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $query->bind_param("s", $username);
        $query->execute();
        $result = $query->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();

            // Check if email is verified
            if ($row['is_verified'] == 0) {
                $error = "Please verify your email before logging in.";
            } elseif (password_verify($password, $row['password'])) {
                // Login successful
                $_SESSION['username'] = $row['username'];
                $_SESSION['user_id'] = $row['id']; // Assuming there's an ID column
                header("Location: dashboard.php"); // Redirect to a dashboard or home page
                exit;
            } else {
                $error = "Invalid password.";
            }
        } else {
            $error = "Username not found.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h1>Login</h1>

    <!-- Success Message After Verification -->
    <?php if (isset($_GET['verified']) && $_GET['verified'] == 'true'): ?>
        <p style="color: green;">Your email has been verified. You can now log in.</p>
    <?php endif; ?>

    <!-- Display error message if any -->
    <?php if (isset($error)): ?>
        <p style="color: red;"><?php echo $error; ?></p>
    <?php endif; ?>

    <form action="login.php" method="POST">
        <label for="username">Username:</label>
        <input type="text" name="username" id="username" required><br>

        <label for="password">Password:</label>
        <input type="password" name="password" id="password" required><br>

        <button type="submit">Login</button>
    </form>

    <a href="register.php">Don't have an account? Register here</a>
</body>
</html>
