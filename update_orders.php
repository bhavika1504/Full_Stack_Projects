<?php 
include 'sidebar.php'; 
include 'db_connection.php'; // Ensure valid database connection

// Check if order_id is set
if (!isset($_GET['order_id']) || empty($_GET['order_id'])) {
    die("Error: Order ID is missing.");
}

$order_id = intval($_GET['order_id']); // Ensure it's an integer

// Fetch order details from the database
$query = "SELECT o.order_id, CONCAT(c.first_name,' ',c.last_name) AS customer_name, 
                 o.address_id, o.order_date, o.total_price, o.status 
          FROM order_mst o
          JOIN customer_reg_mst c ON o.customer_id = c.customer_id 
          WHERE o.order_id = ?";

$stmt = $conn->prepare($query);
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}
$stmt->bind_param("i", $order_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Error: Order not found.");
}

$order = $result->fetch_assoc();

// Fetch order items
$itemQuery = "SELECT oi.order_item_id, m.menu_name, oi.quantity, oi.price 
              FROM order_items_tbl oi
              JOIN menu_mst m ON oi.menu_id = m.menu_id 
              WHERE oi.order_id = ?";

$stmt = $conn->prepare($itemQuery);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$items = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Order</title>
    <link rel="stylesheet" href="css/update_order.css">
</head>
<body>

    <div class="container">
        <h1>Update Order</h1>
        <form action="update_order_process.php" method="POST">
            <input type="hidden" name="order_id" value="<?php echo $order['order_id']; ?>">
            
            <label>Order ID:</label>
            <input type="text" value="<?php echo $order['order_id']; ?>" disabled>
            
            <label>Customer Name:</label>
            <input type="text" value="<?php echo $order['customer_name']; ?>" disabled>
            
            <label>Address:</label>
            <input type="text" name="address" value="<?php echo $order['address_id']; ?>" required>
            
            <label>Order Date:</label>
            <input type="date" name="order_date" value="<?php echo $order['order_date']; ?>" required>
            
            <label>Status:</label>
            <select name="status">
                <option value="Pending" <?php echo ($order['status'] == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                <option value="Completed" <?php echo ($order['status'] == 'Completed') ? 'selected' : ''; ?>>Completed</option>
            </select>
            
            <h3>Order Items</h3>
            <table>
                <tr>
                    <th>Menu Name</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Total</th>
                </tr>
                <?php while ($row = $items->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $row['menu_name']; ?></td>
                    <td>
                        <input type="number" name="quantity[<?php echo $row['order_item_id']; ?>]" value="<?php echo $row['quantity']; ?>" min="1" class="quantity" data-price="<?php echo $row['price']; ?>">
                    </td>
                    <td><?php echo $row['price']; ?></td>
                    <td class="item-total"><?php echo $row['quantity'] * $row['price']; ?></td>
                </tr>
                <?php } ?>
            </table>
            
            <label>Total Price:</label>
            <input type="text" id="total-price" value="<?php echo $order['total_price']; ?>" disabled>
            
            <button type="submit">Update Order</button>
            <button type="button" onclick="window.location.href='manage_orders.php'">BACK</button>
        </form>
    </div>
    
    <script>
        document.querySelectorAll('.quantity').forEach(input => {
            input.addEventListener('input', function () {
                let price = parseFloat(this.dataset.price);
                let quantity = parseInt(this.value);
                let total = price * quantity;
                this.closest('tr').querySelector('.item-total').textContent = total.toFixed(2);
                
                let grandTotal = 0;
                document.querySelectorAll('.item-total').forEach(item => {
                    grandTotal += parseFloat(item.textContent);
                });
                document.getElementById('total-price').value = (grandTotal * 1.05).toFixed(2); // Including 5% tax
            });
        });
    </script>
</body>
</html>


