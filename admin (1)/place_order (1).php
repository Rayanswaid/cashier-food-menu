<?php
session_start();
include 'db_connection.php';

// Ensure the user is logged in
if (!isset($_SESSION['username'])) {
    die("You must be logged in to place an order.");
}

// Check if the cart is not empty
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    die("Your cart is empty. Please add items to your cart before placing an order.");
}

$user_id = $_SESSION['user_id']; // Assuming the user ID is stored in the session
$cart = $_SESSION['cart'];

// Calculate total price
$total_price = 0;
foreach ($cart as $item) {
    $total_price += $item['price'] * $item['quantity'];
}

// Insert the order into the database
$order_query = $conn->prepare("INSERT INTO orders (user_id, total_price) VALUES (?, ?)");
$order_query->bind_param("id", $user_id, $total_price);

if ($order_query->execute()) {
    $order_id = $order_query->insert_id; // Get the generated order ID

    // Insert each cart item into the order_items table
    foreach ($cart as $item) {
        $item_query = $conn->prepare("INSERT INTO order_items (order_id, menu_item_id, quantity, price) VALUES (?, ?, ?, ?)");
        $item_query->bind_param("iiid", $order_id, $item['id'], $item['quantity'], $item['price']);
        $item_query->execute();
    }

    // Clear the cart
    $_SESSION['cart'] = [];
    echo "Order placed successfully! Order ID: " . $order_id;
    header("refresh:2;url=order_history.php");
} else {
    echo "Failed to place order: " . $conn->error;
}
?>
