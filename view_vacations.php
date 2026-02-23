<?php
include 'db_connection.php'; 
include 'sidebar.php'; 


if (!isset($_GET['sub_id']) || empty($_GET['sub_id'])) {
    die("Invalid request: Subscription ID missing.");
}

$subscription_id = mysqli_real_escape_string($conn, $_GET['sub_id']);


$subscription_query = "SELECT customer_id FROM subscription_mst WHERE subscription_id = '$subscription_id'";
$subscription_result = mysqli_query($conn, $subscription_query);
$subscription_data = mysqli_fetch_assoc($subscription_result);

if (!$subscription_data) {
    die("Invalid Subscription ID: No matching record found.");
}

$customer_id = $subscription_data['customer_id'];


$customer_query = "SELECT CONCAT(first_name,' ',last_name) as customer_name FROM customer_reg_mst WHERE customer_id = '$customer_id'";
$customer_result = mysqli_query($conn, $customer_query);
$customer_data = mysqli_fetch_assoc($customer_result);
$customer_name = $customer_data ? $customer_data['customer_name'] : 'Unknown Customer';

// Step 3: Fetch vacations for the subscription
$vacation_query = "SELECT vacation_start_date, vacation_end_date FROM vacation_mode_tbl WHERE subscription_id = '$subscription_id' ORDER BY vacation_start_date DESC";
$vacation_result = mysqli_query($conn, $vacation_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Vacations</title>
    <style>
       
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #FCE4EC; /* Light Pink Background */
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            flex-direction: column;
        }

        .container {
            width: 70%;
            margin-left: 200px;
            margin-bottom: 50px;
            height: 600px;
            margin-top: 10px;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        /* Heading */
        h1 {
            color: #E91E63; /* Vibrant Pink */
            font-size: 28px;
            margin-bottom: 10px;
        }

   
        .customer-name {
            font-size: 28px;
            color: #333;
            margin-bottom: 15px;
        }

        /* Table Styling */
        .vacation-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            background-color: #fff;
            border-radius: 8px;
            overflow: hidden;
            height: 100px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        }

        .vacation-table thead {
            background-color: #E91E63; /* Vibrant Pink */
            color: rgb(0, 0, 0);
        }

        .vacation-table th, 
        .vacation-table td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        .vacation-table tbody tr:hover {
            background-color: #f8bbd0;
        }

        /* Back Button */
        .nav-buttons {
            margin-top: 15px;
        }

        .action-btn {
            background-color: #E91E63; 
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 24px;
            text-decoration: none;
            transition: 0.3s ease-in-out;
            display: inline-block;
        }

        .action-btn:hover {
            background-color: #c2185b; /* Darker Pink */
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

<div class="container">
    <h1>Vacation Details</h1>
    
    <p class="customer-name">Vacations for <strong><?php echo htmlspecialchars($customer_name); ?></strong></p>

    <table class="vacation-table">
        <thead>
            <tr>
                <th>Start Date</th>
                <th>End Date</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if (mysqli_num_rows($vacation_result) > 0) {
                while ($vacation = mysqli_fetch_assoc($vacation_result)) {
                    echo "<tr>
                            <td>" . date("d-m-Y", strtotime($vacation['vacation_start_date'])) . "</td>
                            <td>" . date("d-m-Y", strtotime($vacation['vacation_end_date'])) . "</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='2'>No vacations found.</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <div class="nav-buttons">
        <a href="manage_subscription.php" class="action-btn back-btn">Back to Subscriptions</a>
    </div>
</div>

<footer>
    <p>Tiffins By Naari</p>
</footer>

</body>
</html>
