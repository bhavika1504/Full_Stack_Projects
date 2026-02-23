<?php
session_start();
include 'db_connection.php'; // Ensure this file connects to the database

$query = "
    SELECT 
        p.transaction_id, 
        CONCAT(c.first_name, ' ', c.last_name) AS customer_name, 
        p.order_id,
        p.payment_mode,
        p.payment_status, 
        p.amount, 
        p.payment_date
    FROM payment_mst p
    LEFT JOIN order_mst o ON p.order_id = o.order_id
    LEFT JOIN customer_reg_mst c ON o.customer_id = c.customer_id
    ORDER BY p.payment_date DESC
";

$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Payments</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/manage_payment.css">
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div class="container">
            <h1>PAYMENTS</h1>

    <div class="table-container">
    <table class="payments-table">
        <thead>
            <tr>
                <th>Transaction ID</th>
                <th>Customer Name</th>
                <th>Order Id</th>
                <th>Payment Mode</th>
                <th>Payment Status</th>
                <th>Amount</th>
                <th>Payment Date</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?= htmlspecialchars($row['transaction_id'] ?? 'N/A') ?></td>
                    <td><?= htmlspecialchars($row['customer_name'] ?? 'Unknown Customer') ?></td>
                    <td><?= htmlspecialchars($row['order_id'] ?? 'N/A') ?></td>
                    <td><?= htmlspecialchars($row['payment_mode'] ?? 'N/A') ?></td>
                    <td><?= htmlspecialchars($row['payment_status']) ?></td>
                    <td>Rs. <?= number_format($row['amount'], 2) ?></td>
                    <td><?= htmlspecialchars($row['payment_date']) ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

        </div>
    </div>

    <footer>
        <p>Tiffins By Naari</p>
    </footer>

</body>
</html>
