<?php
include 'db_connection.php'; // Ensure database connection is established
include 'sidebar.php';

$query = "
    SELECT 
        s.subscription_id,  
        CONCAT(c.first_name, ' ', c.last_name) AS customer_name,
        s.subscription_type_id, 
        s.start_date, 
        s.end_date, 
        s.status,
        s.transaction_id,
        s.payment_mode,
        s.amount_paid,
        s.payment_date
    FROM subscription_mst s
    JOIN customer_reg_mst c ON s.customer_id = c.customer_id
    ORDER BY s.start_date DESC"; // Fetch data dynamically

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Subscriptions</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/manage_subscription.css">
</head>
<body>

<div class="container">
    <h1>Manage Subscriptions</h1>
    
    <!-- Add Plan Button -->
    <div class="nav-buttons">
        <a href="add_plan_form.php" class="action-btn add-btn">
            <i class="fas fa-plus"></i> Add New Type
        </a>
    </div>

    <table class="subscriptions-table">
        <thead>
            <tr>
                <th>Customer Name</th>
                <th>Plan</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Status</th>
                <th>Transaction Id</th>
                <th>Payment Mode</th>
                <th>Amount Paid</th>
                <th>Payment Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
                    <td>
                        <?php 
                            $planType = ($row['subscription_type_id'] == 1) ? 'Monthly' : 
                                        (($row['subscription_type_id'] == 2) ? 'Quarterly' : 'Yearly'); 
                            echo $planType; 
                        ?>
                    </td>
                    <td><?php echo date("d-m-Y", strtotime($row['start_date'])); ?></td>
                    <td><?php echo date("d-m-Y", strtotime($row['end_date'])); ?></td>
                    <td><?php echo htmlspecialchars($row['status']); ?></td>
                    <td><?php echo htmlspecialchars($row['transaction_id'] ?? 'N/A'); ?></td>
                    <td><?php echo htmlspecialchars($row['payment_mode'] ?? 'N/A'); ?></td>
                    <td>₹<?php echo number_format($row['amount_paid'] ?? 0, 2); ?></td>
                    <td><?php echo isset($row['payment_date']) ? date("d-m-Y", strtotime($row['payment_date'])) : 'N/A'; ?></td>
                    <td>
                        <a href="view_vacations.php?sub_id=<?php echo $row['subscription_id']; ?>" class="action-btn view-btn">
                            <i class="fas fa-eye"></i> View Vacations
                        </a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>


<footer>
    <p>Tiffins By Naari</p>
</footer>

</body>
</html>
