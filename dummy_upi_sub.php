<?php
session_start();

// Fetch subscription details from session
$subscription_id = $_SESSION['subscription_id'] ?? '0000';
$amount = $_SESSION['total_amt'] ?? '0.00';
$upi_id = "test@upi"; // Replace with actual UPI ID

// Define a static QR Code Image (Replace with actual QR image)
$qr_file = 'images/qrcode.png'; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subscription UPI Payment</title>
    <style>
        body { text-align: center; font-family: Arial, sans-serif; background: #f0f0f0; }
        .container { margin-top: 50px; padding: 20px; border-radius: 10px; display: inline-block; background: white; }
        .btn { background: green; color: white; padding: 10px 20px; border: none; cursor: pointer; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Complete Your Subscription Payment</h2>
        <p><strong>UPI ID:</strong> <?= htmlspecialchars($upi_id) ?></p>
        <p><strong>Amount:</strong> ₹<?= htmlspecialchars($amount) ?></p>
        <p><strong>Subscription ID:</strong> <?= htmlspecialchars($subscription_id) ?></p>
        <a href="subscription_success.php?subscription_id=<?= $subscription_id ?>&status=success" class="btn">Proceed to Payment</a>
    </div>
</body>
</html>
