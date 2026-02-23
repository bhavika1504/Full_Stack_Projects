<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get values from the form
    $subscription_id = $_POST['subscription_id'];
    $amount = $_POST['amount'];
    $payment_mode = $_POST['payment_mode'];

    // Ensure values are valid
    if (empty($subscription_id) || empty($amount) || empty($payment_mode)) {
        die("Invalid payment request.");
    }

    // Redirect to Razorpay payment processing page
    header("Location: razorpay_payment_sub.php?subscription_id=$subscription_id&amount=$amount&payment_mode=$payment_mode");
    exit();
} else {
    die("Invalid request method.");
}
?>
