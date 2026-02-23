<?php
session_start();
require_once 'db_connection.php';

if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit();
}

$customer_id = $_SESSION['customer_id'];

if (!isset($_GET['subscription_id']) || !is_numeric($_GET['subscription_id'])) {
    die("Invalid subscription request.");
}

$subscription_id = intval($_GET['subscription_id']);

// Fetch subscription details
$query = "SELECT s.subscription_id, s.subscription_type_id, t.price, t.subscription_type 
          FROM subscription_mst s 
          JOIN subscription_type_tbl t ON s.subscription_type_id = t.subscription_type_id 
          WHERE s.subscription_id = ? AND s.customer_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $subscription_id, $customer_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Subscription not found.");
}

$subscription = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subscription Confirmation</title>
    <link rel="stylesheet" href="css/payment.css">
</head>
<body>

<?php include 'header.php'; ?>

<div class="confirmation-container">
    <h1>Subscription Confirmation</h1>
    <p><strong>Plan:</strong> <?= htmlspecialchars($subscription['subscription_type']) ?></p>
    <p><strong>Price:</strong> ₹<?= number_format($subscription['price'], 2) ?></p>

    <a href="payment_sub.php?subscription_id=<?= $subscription_id ?>" class="btn-primary">Proceed to Payment</a>
</div>

</body>
</html>
