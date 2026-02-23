<?php
session_start();
require_once 'config.php';
require_once 'db_connection.php';

if (!isset($_SESSION['order_id'], $_SESSION['total_amt'], $_SESSION['customer_id'])) {
    header("Location: error.php?msg=Invalid session data.");
    exit();
}

$order_id = $_SESSION['order_id'];
$grand_total = $_SESSION['total_amt'];
$customer_id = $_SESSION['customer_id'];
$payment_method = $_GET['payment_method'] ?? '';

// Get customer details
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
$customer_email = filter_var(trim($customer['email']), FILTER_VALIDATE_EMAIL) ? trim($customer['email']) : "guest@example.com";
$customer_phone = preg_match('/^\d{10}$/', trim($customer['phone'])) ? trim($customer['phone']) : "0000000000";

// Razorpay Order Create
$orderData = [
    "amount" => $grand_total * 100, // INR to paisa
    "currency" => "INR",
    "receipt" => "order_" . $order_id,
    "payment_capture" => 1
];

$curl = curl_init();
curl_setopt_array($curl, [
    CURLOPT_URL => "https://api.razorpay.com/v1/orders",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_USERPWD => RAZORPAY_KEY_ID . ":" . RAZORPAY_KEY_SECRET,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode($orderData),
    CURLOPT_HTTPHEADER => ["Content-Type: application/json"]
]);

$response = curl_exec($curl);
$http_status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
$error_msg = curl_errno($curl) ? curl_error($curl) : null;
curl_close($curl);

$order = json_decode($response, true);

if (!isset($order['id']) || $http_status !== 200) {
    error_log("Razorpay Order Error: " . json_encode($order) . " | cURL Error: " . $error_msg);
    header("Location: payment_failed.php?msg=Payment initialization failed.");
    exit();
}

$_SESSION['razorpay_order_id'] = $order['id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Redirecting to Razorpay...</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        window.onload = function () {
            const options = {
                key: <?= json_encode(RAZORPAY_KEY_ID); ?>,
                amount: <?= json_encode($order['amount']); ?>,
                currency: "INR",
                name: "Tiffins by Naari",
                description: "Payment for Order #<?= htmlspecialchars($order_id); ?>",
                order_id: <?= json_encode($order['id']); ?>,
                handler: function (response) {
                    window.location.href = "success.php?payment_id=" + response.razorpay_payment_id + "&order_id=<?= $order_id ?>";
                },
                prefill: {
                    name: <?= json_encode($customer_name); ?>,
                    email: <?= json_encode($customer_email); ?>,
                    contact: <?= json_encode($customer_phone); ?>
                },
                theme: {
                    color: "#F37254"
                },
                modal: {
                    ondismiss: function () {
                        alert("Payment cancelled.");
                        window.location.href = "payment_failed.php?msg=Payment cancelled.";
                    }
                }
            };

            var rzp1 = new Razorpay(options);
            rzp1.open();
        };
    </script>
</body>

</html>
