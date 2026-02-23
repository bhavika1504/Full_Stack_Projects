<?php
$order_id = $_GET['order_id'] ?? '0000';
$amount = $_GET['amount'] ?? '0.00';
$upi_id = "test@upi";

// Define a static QR Code Image (Replace with actual QR image)
$qr_file = 'images/qrcode.png'; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UPI Payment</title>
    <style>
        body { text-align: center; font-family: Arial, sans-serif; background: #f0f0f0; }
        .container { margin-top: 50px; padding: 20px; border-radius: 10px; display: inline-block; background: white; }
        .btn { background: green; color: white; padding: 10px 20px; border: none; cursor: pointer; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <img style="height: 100px; width: 100px;" src="images/qrcode.png">
        <h2>Click Below to Proceed</h2>
        <p><strong>UPI ID:</strong> <?= htmlspecialchars($upi_id) ?></p>
        <p><strong>Amount:</strong> ₹<?= htmlspecialchars($amount) ?></p>
        <a href="success.php?order_id=<?= $order_id ?>&status=success" class="btn">Proceed to Payment</a>
    </div>
</body>
</html>
