<?php
session_start();
include 'db_connection.php';

// Check if customer is logged in
if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit();
}

$customer_id = $_SESSION['customer_id']; // Get customer ID from session

$query = "SELECT sm.subscription_id, st.subscription_type, sm.start_date, sm.end_date,
                CASE 
                    WHEN sm.end_date < CURDATE() THEN 'Expired'
                    ELSE sm.status 
                END AS status,
                sm.transaction_id,
                sm.amount_paid,
                sm.payment_mode,
                sm.payment_date
          FROM subscription_mst sm
          JOIN subscription_type_tbl st ON sm.subscription_type_id = st.subscription_type_id
          WHERE sm.customer_id = ? 
          ORDER BY sm.end_date DESC";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Plans</title>
    <link rel="stylesheet" href="css/current_plan.css">
</head>
<body>
    <div id="navigate">
        <?php include 'header.php'; ?>
        
        <h1 class="heading1">Your Plans</h1>

        <?php if ($result->num_rows > 0): ?>
            <table class="subscription-details-table">
                <thead>
                    <tr>
                        <th>Type</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Status</th>
                        <th>Transaction Id</th>
                        <th>Amount Paid</th>
                        <th>Payment Mode</th>
                        <th>Payment Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($subscription = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($subscription['subscription_type']) ?></td>
                            <td><?= htmlspecialchars($subscription['start_date']) ?></td>
                            <td><?= htmlspecialchars($subscription['end_date']) ?></td>
                            <td><?= htmlspecialchars($subscription['status']) ?></td>
                            <td><?= htmlspecialchars($subscription['transaction_id']) ?></td>
                            <td><?= htmlspecialchars($subscription['amount_paid']) ?></td>
                            <td><?= htmlspecialchars($subscription['payment_mode']) ?></td>
                            <td><?= htmlspecialchars($subscription['payment_date']) ?></td>
                                <td>
    <button class="action-btn" onclick="window.location.href='view-vacation-history.php?subscription_id=<?= $subscription['subscription_id'] ?>'">
        View Vacation History
    </button>
    <br> <!-- Ensure proper spacing -->
    <?php if ($subscription['status'] !== "Expired"): ?>
        <button class="action-btn" onclick="window.location.href='add_vacation_form.php'">Add Vacation</button>
    <?php endif; ?>
</td>

                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="text-align: center; font-size: 18px; font-weight: bold; color: gray;">
                No active subscriptions found.
            </p>
        <?php endif; ?>

        <button class="action-btn" id="back-btn" onclick="window.location.href='subscription_new.php'">BACK TO SUBSCRIPTION</button>
    </div>
    <footer>
        <p>&copy; 2024 Tiffins by Naari. All rights reserved.</p>
    </footer>
</body>
</html>
