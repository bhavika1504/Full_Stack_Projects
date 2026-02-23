<?php
session_start();
include 'db_connection.php';

// Check if provider is logged in
if (!isset($_SESSION['provider_id'])) {
    echo "<script>alert('Unauthorized Access!'); window.location.href='login.php';</script>";
    exit();
}

$provider_id = $_SESSION['provider_id'];

// Handle Payment Request
if (isset($_POST['request_payment'])) {
    $payment_id = $_POST['payment_id'];
    
    $updateQuery = "UPDATE payment_mst SET payment_status = 'Completed' WHERE payment_id = ?";
    $stmt = $conn->prepare($updateQuery);
    $stmt->bind_param("i", $payment_id);
    
    if ($stmt->execute()) {
        echo "<script>alert('Payment request submitted successfully! Payment will be received within 24-36 hrs.');
              window.location.href='manage_payment_sp.php';</script>";
        exit();
    } else {
        echo "Error updating record: " . $conn->error;
    }
}

// Fetch Payments with Menu Name
$sql = "SELECT DISTINCT p.payment_id, p.transaction_id, m.menu_name, p.amount, p.payment_status, p.payment_date
        FROM payment_mst p
        JOIN order_mst o ON p.order_id = o.order_id
        JOIN order_items_tbl oi ON o.order_id = oi.order_id
        JOIN menu_mst m ON oi.menu_id = m.menu_id
        WHERE m.provider_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $provider_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Payments</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/manage_payment_sp.css">
</head>
<body>

    <?php include 'sidebar_sp.php'; ?>

    <div class="main-content">
        <div class="container">
            <h1>PAYMENTS</h1>

            <table class="payments-table">
                <thead>
                    <tr>
                        <th>Transaction ID</th>
                        <th>Menu Name</th> <!-- Changed from Order ID to Menu Name -->
                        <th>Payment Status</th>
                        <th>Amount</th>
                        <th>Payment Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0) { 
                        while ($row = $result->fetch_assoc()) { ?>
                            <tr>
                                <td><?= $row['transaction_id'] ? $row['transaction_id'] : "N/A"; ?></td>
                                <td><?= $row['menu_name']; ?></td> <!-- Displaying Menu Name -->
                                <td class="status"><?= $row['payment_status']; ?></td>
                                <td>Rs. <?= number_format($row['amount'], 2); ?></td>
                                <td><?= date('d M Y', strtotime($row['payment_date'])); ?></td>
                                <td>
                                    <?php if ($row['payment_status'] == 'Pending') { ?>
                                        <button class="action-btn request-btn" onclick="confirmRequest(<?= $row['payment_id']; ?>)">
                                            Request Payment
                                        </button>
                                    <?php } else { ?>
                                        <span class="status"><?= $row['payment_status']; ?></span>
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php } 
                    } else { ?>
                        <tr><td colspan="6">No payments found</td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <footer>
        <p>Tiffins By Naari</p>
    </footer>

    <!-- Hidden form for payment request submission -->
    <form id="requestForm" method="POST">
        <input type="hidden" name="payment_id" id="payment_id">
        <input type="hidden" name="request_payment" value="1">
    </form>

    <script>
        function confirmRequest(paymentId) {
            if (confirm("Are you sure you want to request payment for this order?")) {
                document.getElementById("payment_id").value = paymentId;
                document.getElementById("requestForm").submit();
            }
        }
    </script>

</body>
</html>

<?php $conn->close(); ?>
