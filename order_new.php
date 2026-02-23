<?php
session_start();
require_once 'db_connection.php';

// Flag for unauthorized access
$unauthorized_access = false;

// Check if the user is logged in and is a customer
if (!isset($_SESSION['customer_id']) || $_SESSION['user_type'] !== 'Customer') {
    $unauthorized_access = true;
} else {
    $customer_id = intval($_SESSION['customer_id']); // Use customer_id from session

    // Fetch orders for the logged-in customer
    $sql = "SELECT order_id, order_date, status, total_price FROM order_mst WHERE customer_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $customer_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $orders = [];
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }

    $stmt->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Orders</title>
    <link rel="stylesheet" type="text/css" href="css/order.css">
    <script>
        function cancelOrder(orderId) {
            let confirmCancel = confirm("Are you sure you want to cancel this order?");
            if (confirmCancel) {
                // Simulating order cancellation
                document.getElementById("status-" + orderId).innerText = "Cancelled";
                document.getElementById("cancel-btn-" + orderId).style.display = "none"; // Hide button
                alert("Order " + orderId + " has been cancelled.");
            }
        }
    </script>
</head>
<body>
    <?php include 'header.php'; ?>
    <div class="container">
        <h2>Your Orders</h2>
        <?php if ($unauthorized_access) { ?>
            <p style="text-align: center; font-size: 20px; font-weight: bold; color: red;">Unauthorized Access. Please log in as a Customer.</p>
        <?php } else { ?>
            <table class="orders-table">
                <tr>
                    <th>Order Date</th>
                    <th>Status</th>
                    <th>Total Price</th>
                    <th>Actions</th>
                </tr>
                <?php if (count($orders) > 0) { ?>
                    <?php foreach ($orders as $order) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($order['order_date']); ?></td>
                        <td id="status-<?php echo $order['order_id']; ?>"><?php echo htmlspecialchars($order['status']); ?></td>
                        <td>Rs. <?php echo htmlspecialchars($order['total_price']); ?></td>
                        <td>
                            <a href="view_order_details.php?order_id=<?php echo $order['order_id']; ?>" class="action-btn">View Order Details</a>
                            <a href="view_payment_details.php?order_id=<?php echo $order['order_id']; ?>" class="payment-btn">View Payment History</a>
                            <?php if ($order['status'] == "Pending") { ?>
                                <button id="cancel-btn-<?php echo $order['order_id']; ?>" class="action-btn" onclick="cancelOrder('<?php echo $order['order_id']; ?>')">Cancel</button>
                            <?php } ?>
                        </td>
                    </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="4">No orders found.</td>
                    </tr>
                <?php } ?>
            </table>
        <?php } ?>
    </div>
    <footer>
        <p>&copy; 2024 Tiffins by Naari. All rights reserved.</p>
    </footer>
</body>
</html>
