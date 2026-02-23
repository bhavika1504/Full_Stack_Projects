<?php
session_start();
require_once 'db_connection.php';

if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['subscription_id']) || !is_numeric($_GET['subscription_id'])) {
    die("Invalid subscription request.");
}

$subscription_id = intval($_GET['subscription_id']);
$customer_id = $_SESSION['customer_id'];

// Fetch subscription details
$sql = "SELECT s.subscription_id, s.start_date, s.end_date, s.status, t.subscription_type, t.price 
        FROM subscription_mst s 
        JOIN subscription_type_tbl t ON s.subscription_type_id = t.subscription_type_id 
        WHERE s.subscription_id = ? AND s.customer_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $subscription_id, $customer_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Subscription not found.");
}

$subscription = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['payment_mode'])) {
        die("Payment method is required.");
    }

    $payment_mode = trim($_POST['payment_mode']);
    $allowed_methods = ['Credit Card', 'UPI', 'COD'];

    if (!in_array($payment_mode, $allowed_methods)) {
        die("Invalid payment method selected.");
    }

    // Handle COD directly
    if ($payment_mode === 'COD') {
        $payment_status = 'Pending';
        $update_payment_query = "UPDATE subscription_mst 
                                 SET payment_mode = ?, amount_paid = ?, payment_date = NOW(), status = ? 
                                 WHERE subscription_id = ?";
        $payment_stmt = $conn->prepare($update_payment_query);
        $payment_stmt->bind_param("sssi", $payment_mode, $subscription['price'], $payment_status, $subscription_id);

        if ($payment_stmt->execute()) {
            header("Location: subscription_confirmation.php?subscription_id=" . $subscription_id);
            exit();
        } else {
            die("Payment processing failed.");
        }
    }

$_SESSION['subscription_id'] = $subscription_id;
$_SESSION['subscription_price'] = $subscription['price'];

$redirect_url = ($payment_mode === 'UPI') 
    ? "dummy_upi.php?subscription_id={$subscription_id}&amount={$subscription['price']}"
    : "razorpay_payment_sub.php?subscription_id={$subscription_id}&payment_mode={$payment_mode}";

header("Location: $redirect_url");
exit();

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subscription Payment</title>
    <link rel="stylesheet" href="css/sub_payment.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script>
    </script>
</head>
<body>

<?php include 'header.php'; ?>

<div class="payment-container">
    <h2 class="payment-title"><i class="fa fa-credit-card"></i> PAYMENT</h2>

    <h3 class="section-title"><i class="fa fa-wallet"></i> SELECT PAYMENT METHOD</h3>

    <form id="payment-form" action="" method="POST">
        <input type="hidden" name="subscription_id" value="<?= $subscription_id ?>">
        <input type="hidden" name="amount" value="<?= $subscription['price'] ?>">

        <div class="payment-options">
            <label class="payment-method">
                <input type="radio" name="payment_mode" value="Credit Card" required>
                <i class="fa fa-credit-card"></i> <span>Credit/Debit Card</span>
            </label><br>

            <label class="payment-method">
                <input type="radio" name="payment_mode" value="UPI" required>
                <i class="fa fa-mobile-alt"></i> <span>UPI</span>
            </label><br>

            <label class="payment-method">
                <input type="radio" name="payment_mode" value="COD" required>
                <i class="fa fa-hand-holding-usd"></i> <span>Cash On Delivery</span>
            </label><br>
        </div>

        <button type="submit" class="btn-primary">
            <i class="fa fa-check"></i> CONFIRM PAYMENT
        </button>
    </form>
</div>

</body>
</html>

