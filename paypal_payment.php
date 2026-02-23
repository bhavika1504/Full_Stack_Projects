<?php
session_start();
require_once 'config.php';
require_once 'db_connection.php';

if (!isset($_SESSION['order_id']) || !isset($_SESSION['total_amt']) || !isset($_SESSION['customer_id'])) {
    die("Invalid session data.");
}

$order_id = $_SESSION['order_id'];
$grand_total = $_SESSION['total_amt'];
$customer_id = $_SESSION['customer_id'];
$payment_method = $_GET['payment_method'] ?? '';

// Fetch customer details
$customer_query = "SELECT CONCAT(first_name,'',last_name) as name, email, phone FROM customer_reg_mst WHERE customer_id = ?";
$customer_stmt = $conn->prepare($customer_query);
$customer_stmt->bind_param("i", $customer_id);
$customer_stmt->execute();
$customer_result = $customer_stmt->get_result();

if ($customer_result->num_rows === 0) {
    die("Customer details not found.");
}

$customer = $customer_result->fetch_assoc();
$customer_name = $customer['name'];
$customer_email = $customer['email'];
$customer_phone = $customer['phone'];

// Create Razorpay Order
$orderData = [
    "amount" => $grand_total * 100, // Convert to paisa
    "currency" => "INR",
    "receipt" => "order_" . $order_id,
    "payment_capture" => 1, 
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
curl_close($curl);
$order = json_decode($response, true);

if (!isset($order['id'])) {
    die("Failed to create Razorpay order.");
}

$_SESSION['razorpay_order_id'] = $order['id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Processing Razorpay Payment</title>
</head>
<body>
    <h2>Redirecting to Razorpay...</h2>

    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        var options = {
            "key": "<?= RAZORPAY_KEY_ID; ?>",
            "amount": "<?= $order['amount']; ?>",
            "currency": "INR",
            "name": "Tiffins by Naari",
            "description": "Payment for Order #<?= $order_id; ?>",
            "order_id": "<?= $order['id']; ?>",
            "handler": function (response) {
                window.location.href = "success.php?payment_id=" + response.razorpay_payment_id + "&order_id=<?= $order_id; ?>";
            },
            "prefill": {
                "name": "<?= $customer_name; ?>",
                "email": "<?= $customer_email; ?>",
                "contact": "<?= $customer_phone; ?>"
            },
            "theme": {
                "color": "#F37254"
            }
        };
        var rzp = new Razorpay(options);
        rzp.open();
    </script>
</body>
</html>
