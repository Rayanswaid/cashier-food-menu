<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Initialize cart if not already set
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
    echo "Cart initialized.<br>";
}

// Debug POST data
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    echo "Form submitted.<br>";
    echo "POST Data: ";
    print_r($_POST);

    // Validate POST data
    if (isset($_POST['menu_item_id'], $_POST['menu_item_name'], $_POST['menu_item_price'])) {
        $item = [
            'id' => $_POST['menu_item_id'],
            'name' => $_POST['menu_item_name'],
            'price' => $_POST['menu_item_price'],
            'quantity' => 1
        ];

        // Check if the item already exists in the cart
        $exists = false;
        foreach ($_SESSION['cart'] as &$cartItem) {
            if ($cartItem['id'] == $item['id']) {
                $cartItem['quantity']++;
                $exists = true;
                break;
            }
        }

        if (!$exists) {
            $_SESSION['cart'][] = $item;
        }

        echo "Item added to cart: ";
        print_r($item);
    } else {
        echo "Error: Missing POST data.";
    }
} else {
    echo "No form submission detected.<br>";
}

// Set $cart variable for easier access
$cart = $_SESSION['cart'];

// Debug cart session
echo "Current Cart: ";
print_r($cart);
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart</title>
</head>
<body>
    <h1>Your Cart</h1>
    <table border="1">
        <thead>
            <tr>
                <th>Item Name</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($cart) > 0): ?>
                <?php $total = 0; ?>
            <?php foreach ($cart as $item): ?>
                <tr>
                    <td><?php echo $item['name']; ?></td>
                    <td><?php echo $item['price']; ?></td>
                    <td><?php echo $item['quantity']; ?></td>
                    <td><?php echo $item['price'] * $item['quantity']; ?></td>
                 </tr>
                <?php $total += $item['price'] * $item['quantity']; ?>
            <?php endforeach; ?>
                <tr>
                    <td colspan="3">Total</td>
                    <td><?php echo $total; ?></td>
                </tr>
            <?php else: ?>
                <tr>
                    <td colspan="4">Your cart is empty.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
    <a href="menu.php">Back to Menu</a>
    <form action="place_order.php" method="POST">
        <button type="submit">Place Order</button>
    </form>
</body>
</html>
