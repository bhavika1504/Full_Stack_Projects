<?php
session_start();
include 'db_connection.php';

if (!isset($_SESSION["provider_id"])) {
    die("Provider ID not set. Please log in.");
}

if (!isset($_GET['order_id'])) {
    die("Order ID not provided.");
}

$order_id = $_GET['order_id'];
$providerId = $_SESSION["provider_id"];




// Fetch ordered items with menu name, quantity, and price
$itemQuery = "
    SELECT 
        m.menu_name AS tiffin, 
        oi.quantity, 
        oi.price
    FROM order_items_tbl oi
    JOIN menu_mst m ON oi.menu_id = m.menu_id
    WHERE oi.order_id = ?
";

$itemStmt = $conn->prepare($itemQuery);
$itemStmt->bind_param("i", $order_id);
$itemStmt->execute();
$itemResult = $itemStmt->get_result();
$items = $itemResult->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Order</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/view_order_sp.css">
</head>
<body>
<?php include 'sidebar_sp.php'; ?>
<div class="container">
    

    <h2>Ordered Items</h2>
    <table class="order-items">
        <tr>
            <th>Menu Name</th>
            <th>Quantity</th>
            <th>Price</th>
        </tr>
        <?php foreach ($items as $item): ?>
            <tr>
                <td><?php echo htmlspecialchars($item['tiffin']); ?></td>
                <td><?php echo htmlspecialchars($item['quantity']); ?></td>
                <td>₹<?php echo number_format($item['price'], 2); ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <div class="button-container">
    <a href="manage_orders_sp.php" class="btn btn-danger">Back</a>
</div>

</div>
<footer>
        <p>Tiffins By Naari</p>
    </footer>
</body>
</html>
