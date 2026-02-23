<?php
include 'db_connection.php';
$query = "SELECT o.order_id, CONCAT(c.first_name, ' ', c.last_name) AS customer_name, CONCAT(a.street,',',ci.city_name,',',s.state_name,',',co.country_name) AS address, o.order_date, o.total_price, o.status 
          FROM order_mst o
          JOIN customer_reg_mst c ON o.customer_id = c.customer_id
          JOIN address_table a ON o.address_id = a.address_id
          JOIN city_table ci ON a.city_id = ci.city_id
          JOIN state_table s ON ci.state_id = s.state_id
          JOIN country_table co ON s.country_id = co.country_id";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/manage_orders.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>

    <div class="container">
        <h1>Manage Orders</h1>

        <table class="orders-table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer Name</th>
                    <th>Address</th>
                    <th>Order Date</th>
                    <th>Total Price</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?php echo $row['order_id']; ?></td>
                        <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['address']); ?></td>
                        <td><?php echo $row['order_date']; ?></td>
                        <td><?php echo $row['total_price']; ?></td>
                        <td><?php echo $row['status']; ?></td>
                        <td>
                            <button class="action-btn view-btn" onclick="viewOrder(<?php echo $row['order_id']; ?>)">View</button>
                            <button class="action-btn edit-btn" onclick="editOrder(<?php echo $row['order_id']; ?>)">Update</button>
                            <button class="action-btn cancel-btn" onclick="cancelOrder(<?php echo $row['order_id']; ?>)">Cancel</button>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <script>
        function viewOrder(orderId) {
            window.location.href = 'view_order_ad.php?order_id=' + orderId;
        }

        function editOrder(orderId) {
            window.location.href = 'update_orders.php?order_id=' + orderId;
        }

        function cancelOrder(orderId) {
            if (confirm('Are you sure you want to cancel this order?')) {
                window.location.href = 'cancel_order.php?order_id=' + orderId;
            }
        }
    </script>

    <footer>
        <p>Tiffins By Naari</p>
    </footer>
</body>
</html>
<?php mysqli_close($conn); ?>
