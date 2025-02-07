<?php
session_start();
include 'db_connection.php';

// التحقق من تسجيل الدخول كمدير
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header('Location: login.php');
    exit();
}

// إضافة صنف جديد
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_item'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $image_url = $_POST['image_url'];
    $status = $_POST['status'];

    $query = "INSERT INTO MenuItems (name, price, image_url, status) VALUES ('$name', $price, '$image_url', '$status')";
    if ($conn->query($query)) {
        $success = "Menu item added successfully!";
    } else {
        $error = "Error adding menu item: " . $conn->error;
    }
}

// حذف صنف
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_item'])) {
    $item_id = $_POST['item_id'];

    $query = "DELETE FROM MenuItems WHERE item_id = $item_id";
    if ($conn->query($query)) {
        $success = "Menu item deleted successfully!";
    } else {
        $error = "Error deleting menu item: " . $conn->error;
    }
}

// جلب الأطعمة من قاعدة البيانات
$query = "SELECT * FROM MenuItems";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Manage Menu</title>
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
        .form-group {
            margin: 10px 0;
        }
        .form-group input, .form-group select, .form-group button {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
        }
        .menu-item {
            border: 1px solid #ddd;
            margin-bottom: 20px;
            padding: 15px;
            background: #f9f9f9;
        }
        .menu-item h3 {
            margin: 0;
        }
        .menu-item p {
            margin: 5px 0;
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
        <h1>Manage Menu</h1>
        <?php if (isset($success)) { echo "<p class='success'>$success</p>"; } ?>
        <?php if (isset($error)) { echo "<p class='error'>$error</p>"; } ?>

        <!-- إضافة صنف جديد -->
        <form method="POST">
            <h2>Add New Item</h2>
            <div class="form-group">
                <label for="name">Item Name:</label>
                <input type="text" name="name" required>
            </div>
            <div class="form-group">
                <label for="price">Price:</label>
                <input type="number" step="0.01" name="price" required>
            </div>
            <div class="form-group">
                <label for="image_url">Image URL:</label>
                <input type="text" name="image_url" required>
            </div>
            <div class="form-group">
                <label for="status">Status:</label>
                <select name="status" required>
                    <option value="available">Available</option>
                    <option value="unavailable">Unavailable</option>
                </select>
            </div>
            <button type="submit" name="add_item">Add Item</button>
        </form>

        <!-- عرض قائمة الطعام -->
        <h2>Current Menu</h2>
        <?php if ($result->num_rows > 0): ?>
            <?php while ($item = $result->fetch_assoc()): ?>
                <div class="menu-item">
                    <h3><?php echo $item['name']; ?></
