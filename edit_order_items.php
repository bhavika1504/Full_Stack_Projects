<?php
session_start();
include 'db_connection.php';

// Check if order_id is passed in the URL
if (!isset($_GET['order_id'])) {
    die("Order ID not provided.");
}

$order_id = $_GET['order_id'];

// Fetch order items for this order
$orderItemsQuery = "SELECT oi.item_id, m.menu_name, oi.quantity, oi.price
                    FROM order_items_tbl oi
                    JOIN menu_mst m ON oi.menu_id = m.menu_id
                    WHERE oi.order_id = ?";

$stmt = $conn->prepare($orderItemsQuery);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Order Items</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/add_menu.css">
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="container">
    <h1>Edit Order Items</h1>

    <form action="update_order_items_process.php" method="POST">
        <input type="hidden" name="order_id" value="<?php echo htmlspecialchars($order_id); ?>">

        <table>
            <thead>
                <tr>
                    <th>Dish Name</th>
                    <th>Quantity</th>
                    <th>Price</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($item = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item['menu_name']); ?></td>
                        <td>
                            <input type="number" name="quantity[<?php echo $item['item_id']; ?>]" 
                                   value="<?php echo htmlspecialchars($item['quantity']); ?>" min="1" required>
                        </td>
                        <td><?php echo htmlspecialchars($item['price']); ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

        <button type="submit">Update Items</button>
    </form>

</div>

<footer>
    <p>&copy; 2024 Tiffins by Naari. All rights reserved.</p>
</footer>
<?php
session_start();
include 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $order_id = $_POST['order_id'];
    $quantities = $_POST['quantity'];

    foreach ($quantities as $item_id => $new_quantity) {
        $updateQuery = "UPDATE order_items_tbl SET quantity = ? WHERE item_id = ?";
        $stmt = $conn->prepare($updateQuery);
        $stmt->bind_param("ii", $new_quantity, $item_id);
        $stmt->execute();
    }

    echo "<script>alert('Order items updated successfully!'); window.location.href='edit_order_items.php?order_id=$order_id';</script>";
}
?>

</body>
</html>
