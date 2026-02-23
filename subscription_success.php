<?php
session_start();
include 'db_connection.php';

// Ensure customer is logged in
if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit();
}

$customer_id = $_SESSION['customer_id'];

// Fetch latest subscription details
$subscription_query = "
    SELECT sub.subscription_id, sub.start_date, sub.end_date, sub.status, p.subscription_type
    FROM subscription_mst sub
    JOIN subscription_type_tbl p ON sub.subscription_type_id = p.subscription_type_id
    WHERE sub.customer_id = ? 
    ORDER BY sub.start_date DESC 
    LIMIT 1";

$stmt = $conn->prepare($subscription_query);
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $subscription = $result->fetch_assoc();
} else {
    die("No active subscription found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subscription Successful</title>
    <link rel="stylesheet" href="css/subscription_success.css">
</head>
<body>

    <?php include 'header.php'; ?>

    <div class="subscription-success-container">
        <h2>🎉 Subscription Successful!</h2>

        <div class="subscription-details">
            <p><strong>Thank you for subscribing!</strong> Your meal plan is now active.</p>
            <p><strong>Subscription ID:</strong> #SUB<?= htmlspecialchars($subscription['subscription_id']) ?></p>
            <p><strong>Plan:</strong> <?= htmlspecialchars($subscription['subscription_type']) ?></p>
            <p><strong>Start Date:</strong> <?= date("d M Y", strtotime($subscription['start_date'])) ?></p>
            <p><strong>End Date:</strong> <?= date("d M Y", strtotime($subscription['end_date'])) ?></p>
            <p><strong>Status:</strong> <?= $subscription['status'] ?></p>
        </div>

        <div class="subscription-actions">
            <a href="menu_new.php" class="btn-primary">Explore Menu</a>
            <a href="view_current_plan.php" class="btn-secondary">View Subscription</a>
        </div>
    </div>

</body>
</html>
