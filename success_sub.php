<?php
session_start();
require_once 'db_connection.php';

if (!isset($_GET['subscription_id'])) {
    die("Invalid payment request.");
}

$subscription_id = intval($_GET['subscription_id']);

// Validate payment mode
$valid_payment_modes = ["UPI", "Credit Card", "COD"];
// Validate payment mode
$valid_payment_modes = ["UPI", "Credit Card", "COD"];
$payment_mode = isset($_GET['payment_mode']) && in_array($_GET['payment_mode'], $valid_payment_modes) 
    ? $_GET['payment_mode'] 
    : "UPI"; 
$transaction_id = ($payment_mode === "COD") ? "N/A" : uniqid("TXN_");  // Always generate for online payments


// Fetch subscription price from subscription_type_tbl
$subscription_query = "SELECT t.price 
                       FROM subscription_mst s
                       JOIN subscription_type_tbl t ON s.subscription_type_id = t.subscription_type_id
                       WHERE s.subscription_id = ?";
$subscription_stmt = $conn->prepare($subscription_query);
$subscription_stmt->bind_param("i", $subscription_id);
$subscription_stmt->execute();
$subscription_result = $subscription_stmt->get_result();

if ($subscription_result->num_rows === 0) {
    die("Subscription not found.");
}

$subscription = $subscription_result->fetch_assoc();
$total_amount = $subscription['price'];
$payment_status = "Completed";

// Update subscription_mst with payment details
$update_subscription = "UPDATE subscription_mst 
                        SET payment_mode = ?, amount_paid = ?, payment_date = NOW(), status = ? 
                        WHERE subscription_id = ?";
$update_stmt = $conn->prepare($update_subscription);
$update_stmt->bind_param("sdsi", $payment_mode, $total_amount, $payment_status, $subscription_id);

if ($update_stmt->execute()) {
    header("Location: subscription_success.php?subscription_id=" . $subscription_id);
    exit();
} else {
    die("Failed to update subscription record.");
}
?>
