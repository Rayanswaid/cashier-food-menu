<?php
session_start();
include 'db_connection.php';

// التحقق من تسجيل الدخول ككاشير
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'cashier') {
    header('Location: login.php');
    exit();
}

// تحديث حالة الطلب
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $new_status = $_POST['status'];

    $query = "UPDATE Orders SET status = '$new_status' WHERE order_id = $order_id";
    if ($conn->query($query)) {
        $success = "Order status updated successfully!";
    } else {
        $error = "Error updating order: " . $conn->error;
    }
}

// جلب الطلبات من قاعدة البيانات
$query = "SELECT o.order_id, o.order_details, o.status, u.name AS customer_name, o.created_at 
          FROM Orders o
          JOIN Users u ON o.user_id = u.user_id
          ORDER BY o.created_at DESC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cashier - Manage Orders</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 800px;
            margin: 30px auto;
            background: white;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }
        h1 {
            text-align: center;
            margin-bottom: 20px;
        }
        .order {
            margin-bottom: 20px;
            padding: 15px;
            border: 1px solid #ddd;
            background: #f9f9f9;
        }
        .order h3 {
            margin: 0;
        }
        .order p {
            margin: 5px 0;
        }
        .form-group {
            margin: 10px 0;
        }
        .form-group select, .form-group button {
            padding: 10px;
            font-size: 16px;
        }
        .success {
            text-align: center;
            color: green;
        }
        .error {
            text-align: center;
            color: red;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Manage Orders</h1>
        <?php if (isset($success)) { echo "<p class='success'>$success</p>"; } ?>
        <?php if (isset($error)) { echo "<p class='error'>$error</p>"; } ?>

        <?php if ($result->num_rows > 0): ?>
            <?php while ($order = $result->fetch_assoc()): ?>
                <div class="order">
                    <h3>Order #<?php echo $order['order_id']; ?></h3>
                    <p><strong>Customer:</strong> <?php echo $order['customer_name']; ?></p>
                    <p><strong>Details:</strong> <?php echo $order['order_details']; ?></p>
                    <p><strong>Status:</strong> <?php echo ucfirst($order['status']); ?></p>
                    <p><strong>Created At:</strong> <?php echo $order['created_at']; ?></p>
                    <form method="POST" class="form-group">
                        <input type="hidden" name="order_id" value="<?php echo $order['order_id']; ?>">
                        <label for="status">Update Status:</label>
                        <select name="status" required>
                            <option value="pending" <?php if ($order['status'] == 'pending') echo 'selected'; ?>>Pending</option>
                            <option value="in_progress" <?php if ($order['status'] == 'in_progress') echo 'selected'; ?>>In Progress</option>
                            <option value="completed" <?php if ($order['status'] == 'completed') echo 'selected'; ?>>Completed</option>
                        </select>
                        <button type="submit" name="update_status">Update</button>
                    </form>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No orders found.</p>
        <?php endif; ?>
    </div>
</body>
</html>
