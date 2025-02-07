<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session
session_start();

// Include the database connection file
include 'db_connection.php';

// Fetch all menu items from the database
$query = "SELECT * FROM menu_items";
$result = $conn->query($query);

if (!$result) {
    die("Query failed: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Menu</title>
</head>
<body>
    <h1>Food Menu</h1>
    <table border="1">
        <thead>
            <tr>
                <th>Name</th>
                <th>Description</th>
                <th>Price</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['description']; ?></td>
                    <td><?php echo $row['price']; ?></td>
                    <td>
                        <form action="cart.php" method="POST">
                            <input type="hidden" name="menu_item_id" value="<?php echo $row['id']; ?>">
                            <input type="hidden" name="menu_item_name" value="<?php echo $row['name']; ?>">
                            <input type="hidden" name="menu_item_price" value="<?php echo $row['price']; ?>">
                            <button type="submit">Add to Cart</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>
