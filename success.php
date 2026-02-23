<?php
session_start();
require_once 'db_connection.php';

if (!isset($_GET['order_id'])) {
    die("Invalid payment request.");
}

$order_id = intval($_GET['order_id']);

// Validate payment mode
$valid_payment_modes = ["UPI", "Credit Card", "COD"];
$payment_mode = isset($_GET['payment_mode']) && in_array($_GET['payment_mode'], $valid_payment_modes) 
    ? $_GET['payment_mode'] 
    : "UPI"; // Default to UPI if not provided

// Generate transaction ID if not provided for online payments
if ($payment_mode === "COD") {
    $transaction_id = "N/A";
} else {
    $transaction_id = isset($_GET['transaction_id']) ? $_GET['transaction_id'] : uniqid("TXN");
}

// Check if payment already exists
$check_query = "SELECT payment_status FROM payment_mst WHERE order_id = ?";
$check_stmt = $conn->prepare($check_query);
$check_stmt->bind_param("i", $order_id);
$check_stmt->execute();
$result = $check_stmt->get_result();

if ($result->num_rows > 0) {
    $payment = $result->fetch_assoc();
    if ($payment['payment_status'] === "Completed") {
        die("Payment is already completed for this order.");
    }

    // Update existing payment record with transaction ID
    $update_payment = "UPDATE payment_mst SET payment_status = 'Completed', transaction_id = ?, payment_mode = ? WHERE order_id = ?";
    $update_stmt = $conn->prepare($update_payment);
    $update_stmt->bind_param("ssi", $transaction_id, $payment_mode, $order_id);
    $update_stmt->execute();

    header("Location: order_confirmation.php?order_id=" . $order_id);
    exit();
}

// Fetch order total amount
$order_query = "SELECT total_price FROM order_mst WHERE order_id = ?";
$order_stmt = $conn->prepare($order_query);
$order_stmt->bind_param("i", $order_id);
$order_stmt->execute();
$order_result = $order_stmt->get_result();

if ($order_result->num_rows === 0) {
    die("Order not found.");
}

$order = $order_result->fetch_assoc();
$total_amount = $order['total_price'];

$payment_status = "Completed";

// Insert new payment record
$insert_query = "INSERT INTO payment_mst (order_id, payment_status, amount, payment_mode, transaction_id, payment_date, created_at) 
                 VALUES (?, ?, ?, ?, ?, NOW(), NOW())";
$insert_stmt = $conn->prepare($insert_query);
$insert_stmt->bind_param("isdss", $order_id, $payment_status, $total_amount, $payment_mode, $transaction_id);

if ($insert_stmt->execute()) {
    header("Location: order_confirmation.php?order_id=" . $order_id);
    exit();
} else {
    die("Failed to insert payment record.");
}
?>
