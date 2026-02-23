<?php
include 'db_connection.php'; // Ensure database connection

if (!isset($_GET['order_id']) || empty($_GET['order_id'])) {
    die("Error: Order ID is missing.");
}

$order_id = intval($_GET['order_id']); // Ensure order_id is an integer

// ✅ Update order status to "Cancelled"
$query = "UPDATE order_mst SET status = 'Cancelled' WHERE order_id = ?";
$stmt = $conn->prepare($query);

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param("i", $order_id);

if ($stmt->execute()) {
    echo "<script>
            alert('Order has been cancelled successfully!');
            window.location.href = 'manage_orders.php';
          </script>";
} else {
    die("Execution failed: " . $stmt->error);
}
?>
