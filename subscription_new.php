<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subscription Plans</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/subscription_new.css">
</head>
<body>

    <?php include 'header.php'; ?>

    <div class="container">
        <section id="subscription-options">
            <h1>Select Your Subscription Plan</h1>

            <?php if (!isset($_SESSION['customer_id'])): ?>
                <p style="text-align: center; font-size: 20px; font-weight: bold; color: red;">
                    Unauthorized Access. Please log in as a Customer.
                </p>
            <?php else: ?>
                <div class="subscription-cards">
                    <div class="card">
                        <h3>Monthly</h3>
                        <p>Access all services for 30 days.</p>
                        <p><strong>Price:</strong> Rs. 1500.00</p>
                    </div>

                    <div class="card">
                        <h3>Quarterly</h3>
                        <p>Access all services for 90 days.</p>
                        <p><strong>Price:</strong> Rs. 4000.00</p>
                    </div>

                    <div class="card">
                        <h3>Yearly</h3>
                        <p>Access all services for 365 days.</p>
                        <p><strong>Price:</strong> Rs. 15000.00</p>
                    </div>
                </div>
                <div class="subscribe-btn">
                <button class="action-btn highlight-btn" onclick="window.location.href='subscription_form.php'">Subscribe Now</button>
                </div>
                <div class="view-button-container">
                    <button class="action-btn" onclick="window.location.href='current_plan.php'">View Your Plans</button>

                </div>
            <?php endif; ?>
        </section>
    </div>
    <footer>
        <p>&copy; 2024 Tiffins by Naari. All rights reserved.</p>
    </footer>


</body>
</html>