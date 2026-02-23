<?php
include 'db_connection.php'; // Include your database connection file

$payments = []; // Always initialize to prevent undefined variable errors

if (isset($_GET['order_id'])) {
    $order_id = intval($_GET['order_id']); // Ensure it's a valid integer

    // Query to fetch payment details from the database
    $sql = "SELECT amount, payment_mode, transaction_id, payment_date, payment_status FROM payment_mst WHERE order_id = ?";
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        die("Database error: " . $conn->error);
    }

    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        die("No payment details found for this order.");
    }

    while ($row = $result->fetch_assoc()) {
        $payments[] = $row;
    }
} else {
    die("Order ID not provided.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Details</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #FCE4EC;
            color: #333;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 80%;
            margin: 50px auto;
            padding: 20px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        h2 {
            color: #D81B60;
            font-size: 44px;
            margin-bottom: 20px;
        }
        .payment-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .payment-table th, .payment-table td {
            padding: 12px;
            text-align: center;
            border: 1px solid #ddd;
        }
        .payment-table th {
            background-color: #D81B60;
            color: white;
            font-size: 16px;
        }
        .payment-table tr:nth-child(even) {
            background-color: #F8BBD0;
        }
        .payment-table tr:nth-child(odd) {
            background-color: #FFF;
        }
        .btn-danger {
            display: inline-block;
            background-color: #D81B60;
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: bold;
            transition: 0.3s;
            margin-top: 20px;
        }
        .btn-danger:hover {
            background-color: #AD1457;
        }
        footer {
    text-align: center;
    background-color: #D81B60;
    color: #fff;
    padding: 10px 0;
    position: fixed;
    bottom: 0;
    width: 100%;
}

footer p {
    margin: 0;
    font-size: 14px;
}
    </style>
</head>
<body>
    <?php include 'header.php'; ?>
    <div class="container payment-history-container">
        <h2>Payment Details</h2>
        <table class="payment-table">
            <tr>
                <th>Amount (Rs.)</th>
                <th>Payment Mode</th>
                <th>Transaction ID</th>
                <th>Payment Date</th>
                <th>Payment Status</th>
            </tr>
            <?php foreach ($payments as $payment) { ?>
            <tr>
                <td><?php echo $payment['amount']; ?></td>
                <td><?php echo $payment['payment_mode']; ?></td>
                <td><?php echo $payment['transaction_id']; ?></td>
                <td><?php echo $payment['payment_date']; ?></td>
                <td style="color: <?php echo ($payment['payment_status'] == 'Completed') ? 'green' : (($payment['payment_status'] == 'Pending') ? 'orange' : 'red'); ?>">
                    <?php echo $payment['payment_status']; ?>
                </td>
            </tr>
            <?php } ?>
        </table>
        <a href="order_new.php" class="btn btn-danger">Back</a>
    </div>
    <footer>
        <p>&copy; 2024 Tiffins by Naari. All rights reserved.</p>
    </footer>
</body>
</html>
