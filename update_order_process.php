<?php 
include 'db_connection.php'; // Ensure this file contains a valid database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $order_id = intval($_POST['order_id']);
    $address = $_POST['address'];
    $order_date = $_POST['order_date'];
    $status = $_POST['status'];
    $quantities = $_POST['quantity']; // Array of quantities

    // ✅ Debugging: Check if order_id is valid
    if (!$order_id) {
        die("Error: Invalid Order ID.");
    }

    // ✅ Update order details in order_mst table
    $query = "UPDATE order_mst SET address_id = ?, order_date = ?, status = ? WHERE order_id = ?";
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param("sssi", $address, $order_date, $status, $order_id);
    
    if (!$stmt->execute()) {
        die("Execution failed: " . $stmt->error);
    }

    // ✅ Debugging: Check if items array exists
    if (!isset($quantities) || empty($quantities)) {
        die("Error: No order items found.");
    }

    // ✅ Update order items
    foreach ($quantities as $order_item_id => $quantity) {
        $updateItemQuery = "UPDATE order_items_tbl SET quantity = ? WHERE order_item_id = ?";
        $stmt = $conn->prepare($updateItemQuery);
        if (!$stmt) {
            die("Prepare failed (items): " . $conn->error);
        }
        $stmt->bind_param("ii", $quantity, $order_item_id);
        
        if (!$stmt->execute()) {
            die("Execution failed (items): " . $stmt->error);
        }
    }

    // ✅ Redirect with JavaScript Alert
    echo "<script>
            alert('Order updated successfully!');
            window.location.href = 'manage_orders.php';
          </script>";
    exit();
} else {
    echo "Invalid request.";
}
?>
