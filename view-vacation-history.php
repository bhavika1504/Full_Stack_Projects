<?php
session_start();
include 'db_connection.php';

// Check if customer is logged in
if (!isset($_SESSION['customer_id'])) {
    echo "<p style='text-align: center; font-size: 20px; font-weight: bold; color: red;'>
            Unauthorized Access. Please log in as a Customer.
          </p>";
    exit();
}


if (!isset($_GET['subscription_id']) || empty($_GET['subscription_id'])) {
    echo "<p style='text-align: center; font-size: 18px; font-weight: bold; color: gray;'>
            Invalid Subscription ID.
          </p>";
    exit();
}

$subscription_id = intval($_GET['subscription_id']);

$query = "SELECT 
            DATE_FORMAT(vacation_start_date, '%d-%m-%Y') AS vacation_start_date, 
            DATE_FORMAT(vacation_end_date, '%d-%m-%Y') AS vacation_end_date 
          FROM vacation_mode_tbl 
          WHERE subscription_id = ? 
          ORDER BY vacation_start_date DESC";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $subscription_id);
$stmt->execute();
$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vacation History</title>
    <link rel="stylesheet" href="css/vacation_history.css">
    <style>
        /* Table Styling */
        .subscription-details-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            background-color: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        }

        .subscription-details-table thead {
            background-color: #E91E63; /* Vibrant Pink */
            color:rgb(0, 0, 0);

        }
        th
        {
            font-size: 30px;
        }
        td{
            font-size: 20px;
        }
        .subscription-details-table th, 
        .subscription-details-table td {
            padding: 12px;
            text-align: center;
            
            border-bottom: 1px solid #ddd;
        }

        .subscription-details-table tbody tr:hover {
            background-color: #f8bbd0;
        }

        .action-btn {
            background-color: #E91E63; 
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 25px;
            transition: 0.3s ease-in-out;
            display: inline-block;
        }

        .action-btn:hover {
            background-color: #c2185b; /* Darker Pink */
        }

        .heading1 {
            color: #E91E63;
            text-align: center;
            font-size: 50px;
            margin-top: 10px;
            margin-bottom: 10px;
        }

        .button-container {
            text-align: center;
            margin-top: 15px;
        }

        @media (max-width: 600px) {
            .subscription-details-table th, 
            .subscription-details-table td {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <div id="navigate">
        <?php include 'header.php'; ?>
        
        <h1 class="heading1">Vacation History</h1>

        <?php if ($result->num_rows > 0): ?>
            <table class="subscription-details-table">
                <thead>
                    <tr>
                        <th>Start Date</th>
                        <th>End Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['vacation_start_date']) ?></td>
                            <td><?= htmlspecialchars($row['vacation_end_date']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="text-align: center; font-size: 18px; font-weight: bold; color: gray;">
                No vacation history found.
            </p>
        <?php endif; ?>

        <!-- Button Below Table -->
        <div class="button-container">
            <button class="action-btn" onclick="window.location.href='current_plan.php'">
                View Current Plan
            </button>
        </div>
    </div>
    <footer>
        <p>&copy; 2024 Tiffins by Naari. All rights reserved.</p>
    </footer>
</body>
</html>
