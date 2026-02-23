<?php
session_start();
require_once 'db_connection.php';
require_once 'config.php';

if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit();
}

$customer_id = $_SESSION['customer_id'];

if (!isset($_GET['order_id']) || !is_numeric($_GET['order_id'])) {
    die("Invalid order request.");
}

$order_id = intval($_GET['order_id']);

// Fetch order details
$order_query = "SELECT total_price FROM order_mst WHERE order_id = ? AND customer_id = ?";
$order_stmt = $conn->prepare($order_query);
$order_stmt->bind_param("ii", $order_id, $customer_id);
$order_stmt->execute();
$order_result = $order_stmt->get_result();

if ($order_result->num_rows === 0) {
    die("Order not found.");
}

$order = $order_result->fetch_assoc();
$grand_total = $order['total_price'];
$_SESSION['total_amt'] = $grand_total;
$_SESSION['order_id'] = $order_id;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['payment_method'])) {
        die("Payment method is required.");
    }

    $payment_method = trim($_POST['payment_method']);
    $allowed_methods = ['Credit Card', 'UPI', 'COD'];

    if (!in_array($payment_method, $allowed_methods)) {
        die("Invalid payment method selected.");
    }

    if ($payment_method === 'COD') {
        $payment_status = 'Pending';
        $insert_payment_query = "INSERT INTO payment_mst (order_id, payment_status, amount, payment_mode, transaction_id, payment_date, created_at) VALUES (?, ?, ?, ?, NULL, NOW(), NOW())";
        $payment_stmt = $conn->prepare($insert_payment_query);
        $payment_stmt->bind_param("isss", $order_id, $payment_status, $grand_total, $payment_method);

        if ($payment_stmt->execute()) {
            header("Location: order_confirmation.php?order_id=" . $order_id);
            exit();
        } else {
            die("Payment processing failed.");
        }
    }

    $redirect_url = ($payment_method === 'UPI') 
        ? "dummy_upi.php?order_id={$order_id}&amount={$grand_total}"
        : "razorpay_payment.php?order_id={$order_id}&payment_method={$payment_method}";
    
    header("Location: $redirect_url");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Page</title>
    <link rel="stylesheet" href="css/payment.css">
</head>
<body>
<?php include 'header.php';?>
<div class="payment-container">
    <h1>Payment</h1>

    <div class="order-summary">
        <h3>Order Summary</h3>
        <p><strong>Order ID:</strong> #<?= htmlspecialchars($order_id) ?></p>
        <p><strong>Total Amount:</strong> ₹<?= number_format($grand_total, 2) ?></p>
    </div>

    <div class="payment-methods">
        <h3>Select Payment Method</h3>
        <form method="POST">
            <div class="payment-option">
                <input type="radio" name="payment_method" value="Credit Card" id="card" required>
                <label for="card">
                    <i class="fas fa-credit-card"></i> Credit/Debit Card
                </label>
            </div>

            <div class="payment-option">
                <input type="radio" name="payment_method" value="UPI" id="upi">
                <label for="upi">
                    <i class="fas fa-mobile-alt"></i> UPI
                </label>
            </div>

            <div class="payment-option">
                <input type="radio" name="payment_method" value="COD" id="cod">
                <label for="cod">
                    <i class="fas fa-money-bill-wave"></i> Cash On Delivery
                </label>
            </div>

            <button type="submit" class="btn-primary">Proceed to Payment</button>
        </form>
    </div>
</div>

<footer>
    &copy; <?= date("Y") ?> Tiffins by Naari. All Rights Reserved.
</footer>

<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</body>
</html>
