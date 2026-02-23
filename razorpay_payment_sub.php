<?php
session_start();
require_once 'config.php';
require_once 'db_connection.php';

// Validate session data
if (!isset($_SESSION['subscription_id'], $_SESSION['subscription_price'], $_SESSION['customer_id'])) {
    header("Location: error.php?msg=Invalid session data.");
    exit();
}

$subscription_id = $_SESSION['subscription_id'];
$subscription_price = $_SESSION['subscription_price'];
$customer_id = $_SESSION['customer_id'];
$payment_method = $_GET['payment_method'] ?? '';

// Fetch customer details
$customer_query = "SELECT first_name, last_name, email, phone FROM customer_reg_mst WHERE customer_id = ?";
$customer_stmt = $conn->prepare($customer_query);
$customer_stmt->bind_param("i", $customer_id);
$customer_stmt->execute();
$customer_result = $customer_stmt->get_result();

if ($customer_result->num_rows === 0) {
    header("Location: error.php?msg=Customer details not found.");
    exit();
}

$customer = $customer_result->fetch_assoc();
$customer_name = trim($customer['first_name'] . ' ' . $customer['last_name']);
$customer_email = trim($customer['email']);
$customer_phone = trim($customer['phone']);

// Create Razorpay Order
$orderData = [
    "amount" => $subscription_price * 100, // Convert to paisa
    "currency" => "INR",
    "receipt" => "subscription_" . $subscription_id,
    "payment_capture" => 1,
];

$curl = curl_init();
curl_setopt_array($curl, [
    CURLOPT_URL => "https://api.razorpay.com/v1/orders",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_USERPWD => RAZORPAY_KEY_ID . ":" . RAZORPAY_KEY_SECRET,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode($orderData, JSON_UNESCAPED_SLASHES),
    CURLOPT_HTTPHEADER => ["Content-Type: application/json"]
]);

$response = curl_exec($curl);
$http_status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
curl_close($curl);

$order = json_decode($response, true);

if (!isset($order['id']) || $http_status !== 200) {
    header("Location: payment_failed.php?msg=Payment initialization failed.");
    exit();
}

$_SESSION['razorpay_order_id'] = $order['id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Processing Payment</title>
</head>
<body>
    <h2>Redirecting to Razorpay...</h2>

    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        var options = {
            "key": "<?= RAZORPAY_KEY_ID ?>",
            "amount": <?= $order['amount'] ?>,
            "currency": "INR",
            "name": "Tiffins by Naari",
            "order_id": "<?= $order['id'] ?>",
            "handler": function (response) {
                window.location.href = "success_sub.php?payment_id=" + response.razorpay_payment_id + "&subscription_id=<?= $subscription_id ?>";
            }
        };
        var rzp = new Razorpay(options);
        rzp.open();
    </script>
</body>
</html>
