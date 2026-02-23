<?php
// cancel.php - Handle payment cancellation
session_start();
include 'db_connection.php';

if (!isset($_GET['order_id'])) {
    die("Invalid request.");
}

$order_id = intval($_GET['order_id']);

// Redirect to payment page
header("Location: payment.php?order_id=" . $order_id . "&status=cancelled");
exit();
?>