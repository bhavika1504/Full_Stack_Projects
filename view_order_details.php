<?php
require_once 'db_connection.php'; // Database connection

if (!isset($_GET['order_id'])) {
    die("Order ID not provided.");
}

$order_id = intval($_GET['order_id']);

// Fetch order details, including delivery address
$sql_order = "SELECT o.order_date, o.total_price, o.status, 
       CONCAT(a.street, ', ', c.city_name, ', ', s.state_name, ', ', co.country_name) AS delivery_address
FROM order_mst o
JOIN address_table a ON o.address_id = a.address_id
JOIN city_table c ON a.city_id = c.city_id
JOIN state_table s ON c.state_id = s.state_id
JOIN country_table co ON s.country_id = co.country_id
WHERE o.order_id = ?;
";
$stmt_order = $conn->prepare($sql_order);
$stmt_order->bind_param("i", $order_id);
$stmt_order->execute();
$result_order = $stmt_order->get_result();

if ($result_order->num_rows === 0) {
    die("Order not found.");
}

$order = $result_order->fetch_assoc();
$stmt_order->close();

$sql_items = "SELECT m.menu_name, oi.quantity, oi.price 
              FROM order_items_tbl oi
              JOIN menu_mst m ON oi.menu_id = m.menu_id
              WHERE oi.order_id = ?";

$stmt_items = $conn->prepare($sql_items);
$stmt_items->bind_param("i", $order_id);
$stmt_items->execute();
$result_items = $stmt_items->get_result();


$items = [];
while ($row = $result_items->fetch_assoc()) {
    $items[] = $row;
}

$stmt_items->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Order</title>
    <link rel="stylesheet" href="css/view_order_dets.css">
</head>
<body>
<?php include 'header.php'; ?>

<div class="container">
    <h1>Order Details</h1>
    <table class="order-details">
        <tr><th>Order Date:</th><td><?php echo htmlspecialchars($order['order_date']); ?></td></tr>
        <tr><th>Total Price:</th><td>₹<?php echo htmlspecialchars($order['total_price']); ?></td></tr>
        <tr><th>Status:</th><td><?php echo htmlspecialchars($order['status']); ?></td></tr>
        <tr><th>Delivery Address:</th><td><?php echo htmlspecialchars($order['delivery_address']); ?></td></tr>
    </table>

    <h2>Ordered Items</h2>
    <table class="order-items">
        <tr>
            <th>Item Name</th>
            <th>Quantity</th>
            <th>Price (₹)</th>
            <th>Subtotal (₹)</th>
        </tr>
        <?php foreach ($items as $item): ?>
            <tr>
                <td><?php echo htmlspecialchars($item['menu_name']); ?></td>
                <td><?php echo htmlspecialchars($item['quantity']); ?></td>
                <td><?php echo htmlspecialchars($item['price']); ?></td>
                <td>₹<?php echo htmlspecialchars($item['quantity'] * $item['price']); ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
    <div class="button-container">
    <button class="btn btn-danger" onclick="window.location.href = 'order_new.php'">Back</button>
</div>

<footer>
        <p>&copy; 2024 Tiffins by Naari. All rights reserved.</p>
    </footer>
</div>
</body>
</html>
