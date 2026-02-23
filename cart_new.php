<?php
session_start();
include 'db_connection.php';

// Ensure the cart session is initialized
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Remove an item from the cart
if (isset($_GET['remove'])) {
    $menu_id = intval($_GET['remove']);
    unset($_SESSION['cart'][$menu_id]);
    header("Location: cart_new.php");
    exit();
}

$total_price = 0;
foreach ($_SESSION['cart'] as $item) {
    $total_price += $item['menu_price'] * $item['quantity'];
}

$tax_rate = 0.05;
$total_price_with_tax = $total_price + ($total_price * $tax_rate);

// Handle checkout process
if (isset($_POST['checkout'])) {
    if (!isset($_SESSION['customer_id'])) {
        echo "<script>alert('Please log in to place an order!'); window.location.href='login.php';</script>";
        exit();
    }
    
    $customer_id = $_SESSION['customer_id'];
    $order_date = date('Y-m-d H:i:s');
    $status = 'Pending';

    // Fetch Customer's Address ID
    $stmt = $conn->prepare("SELECT address_id FROM customer_reg_mst WHERE customer_id = ?");
    $stmt->bind_param("i", $customer_id);
    $stmt->execute();
    $addressResult = $stmt->get_result();
    
    if ($addressResult->num_rows == 0) {
        echo "<script>alert('Please add an address before placing an order!'); window.location.href='add_address.php';</script>";
        exit();
    }

    $addressRow = $addressResult->fetch_assoc();
    $address_id = $addressRow['address_id'];
    $stmt->close();

    // Insert into cart_table
    $stmt = $conn->prepare("INSERT INTO cart_table (customer_id, created_at) VALUES (?, ?)");
    $stmt->bind_param("is", $customer_id, $order_date);
    $stmt->execute();
    $cart_id = $stmt->insert_id;
    $stmt->close();

    // Insert each cart item into cart_items
    $stmt = $conn->prepare("INSERT INTO cart_items (cart_id, menu_id, quantity, price) VALUES (?, ?, ?, ?)");
    foreach ($_SESSION['cart'] as $menu_id => $item) {
        $stmt->bind_param("iiid", $cart_id, $menu_id, $item['quantity'], $item['menu_price']);
        $stmt->execute();
    }
    $stmt->close();

    $stmt = $conn->prepare("INSERT INTO order_mst (customer_id, cart_id, address_id, order_date, status, total_price) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iiissd", $customer_id, $cart_id, $address_id, $order_date, $status, $total_price_with_tax);
    $stmt->execute();
    $order_id = $stmt->insert_id;
    $stmt->close();

    if (!$order_id) {
        die("Error: Order ID not set. Check order_mst insertion.");
    }

    // Insert into order_items_tbl (No need for extra menu lookup)
    $stmt = $conn->prepare("INSERT INTO order_items_tbl (order_id, menu_id, quantity, price) VALUES (?, ?, ?, ?)");
    
    foreach ($_SESSION['cart'] as $menu_id => $item) {
        $stmt->bind_param("iiid", $order_id, $menu_id, $item['quantity'], $item['menu_price']);
        if (!$stmt->execute()) {
            die("Error inserting into order_items_tbl: " . $stmt->error);
        }
    }
    $stmt->close();

    // Clear cart and redirect to payment
    $_SESSION['cart'] = [];
    header("Location: payment_new.php?order_id=$order_id");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart</title>
    <link rel="stylesheet" href="css/cart_new.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="cart-container">
        <h2>Your Cart</h2>

        <?php if (!empty($_SESSION['cart'])) { ?>
            <form method="POST" action="">
                <table>
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                            <th>Remove</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($_SESSION['cart'] as $menu_id => $item) { ?>
                            <tr>
                                <td><?= htmlspecialchars($item['menu_name']) ?></td>
                                <td>₹<?= number_format($item['menu_price'], 2) ?></td>
                                <td>
                                    <input type="number" value="<?= $item['quantity'] ?>" min="1" readonly>
                                </td>
                                <td>₹<?= number_format($item['menu_price'] * $item['quantity'], 2) ?></td>
                                <td>
                                    <a href="cart_new.php?remove=<?= $menu_id ?>" class="remove-btn" onclick="return confirm('Remove this item?')">DELETE</a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>

                <div class="cart-summary">
                    <h3>Total: ₹<?= number_format($total_price, 2) ?></h3>
                    <a href="menu_new.php" class="btn-secondary">Explore Menu</a>
                    <button type="submit" name="checkout" class="btn-primary">Proceed to Checkout</button>
                </div>
            </form>
        <?php } else { ?>
            <p>Your cart is empty.</p>
            <div class="cart-actions">
                <a href="menu_new.php" class="btn-primary">Explore Menu</a>
            </div>
        <?php } ?>
    </div>
    <footer class="footer-container">
        <p>&copy; 2024 Tiffins by Naari. All rights reserved.</p>
    </footer>

</body>
</html>
