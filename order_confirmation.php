<?php
session_start();
include 'db_connection.php';

// Ensure customer is logged in
if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit();
}

$customer_id = $_SESSION['customer_id'];


// Get order_id from the URL or fetch the latest one
$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : null;

if (!$order_id) {
    $latest_order_query = "SELECT order_id FROM order_mst WHERE customer_id = ? ORDER BY order_date DESC LIMIT 1";
    $stmt = $conn->prepare($latest_order_query);
    $stmt->bind_param("i", $customer_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $order_id = $row['order_id'];
    } else {
        die("No recent order found.");
    }
}

// Fetch all orders for the customer
$orders_query = "SELECT order_id, order_date, total_price, status FROM order_mst WHERE customer_id = ? ORDER BY order_date DESC";
$orders_stmt = $conn->prepare($orders_query);
$orders_stmt->bind_param("i", $customer_id);
$orders_stmt->execute();
$orders_result = $orders_stmt->get_result();

// Fetch details of the selected order
$order_query = "
    SELECT o.order_id, o.order_date, o.total_price, o.status, 
           c.first_name, c.last_name, a.street 
    FROM order_mst o 
    JOIN customer_reg_mst c ON o.customer_id = c.customer_id 
    JOIN address_table a ON c.address_id = a.address_id 
    WHERE o.order_id = ?";

$order_stmt = $conn->prepare($order_query);
$order_stmt->bind_param("i", $order_id);
$order_stmt->execute();
$order_result = $order_stmt->get_result();

if ($order_result->num_rows > 0) {
    $order = $order_result->fetch_assoc();
} else {
    die("Order not found.");
}

// Fetch order items with correct menu_id mapping
$order_items_query = "
    SELECT oi.order_item_id, oi.quantity, oi.price, m.menu_name
    FROM order_items_tbl oi 
    JOIN menu_mst m ON oi.menu_id = m.menu_id 
    WHERE oi.order_id = ?";

$order_items_stmt = $conn->prepare($order_items_query);
$order_items_stmt->bind_param("i", $order_id);
$order_items_stmt->execute();
$order_items_result = $order_items_stmt->get_result();

$order_items = [];
while ($item = $order_items_result->fetch_assoc()) {
    $order_items[] = $item;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation</title>
    <link rel="stylesheet" href="css/order_confirmation.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="order-confirmation-container">
        <h2>Order Confirmation</h2>

        <div class="order-summary">
            <h3>Order Details</h3>
            <p><strong>Order ID:</strong> <?= htmlspecialchars($order['order_id']) ?></p>
            <p><strong>Order Date:</strong> <?= htmlspecialchars($order['order_date']) ?></p>
            <p><strong>Total Price:</strong> ₹<?= number_format($order['total_price'], 2) ?></p>
            <p><strong>Status:</strong> <?= htmlspecialchars($order['status']) ?></p>
        </div>

        <div class="customer-details">
            <h3>Customer Details</h3>
            <p><strong>Name:</strong> <?= htmlspecialchars($order['first_name'] . " " . $order['last_name']) ?></p>
            <p><strong>Delivery Address:</strong> <?= htmlspecialchars($order['street']) ?></p>
        </div>

        <div class="order-items">
            <h3>Order Items</h3>
            <table>
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($order_items as $item) { ?>
                        <tr>
                            <td><?= htmlspecialchars($item['menu_name']) ?></td>
                            <td><?= $item['quantity'] ?></td>
                            <td>₹<?= number_format($item['price'], 2) ?></td>
                            <td>₹<?= number_format($item['quantity'] * $item['price'], 2) ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <div class="order-actions">
            <a href="menu_new.php" class="btn-primary">Continue Shopping</a>
        </div>
    </div>
</body>
</html>
