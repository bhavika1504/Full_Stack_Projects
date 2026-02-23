<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Provider Dashboard</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap');

        /* Body Styling */
        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            display: flex;
            height: 100vh;
            background: linear-gradient(135deg, #FCE4EC, #F8BBD0);
            overflow: hidden;
        }

        /* Sidebar */
        .sidebar {
            z-index: 10;
        }

        /* Main Content Styling */
        .main-content {
            margin-left: 250px;
            flex-grow: 1;
            padding: 20px 40px;
            position: relative; /* To contain the overlay */
            color: #333;
            background: url('images/bgImage2.png') no-repeat center center/cover; /* Replace with your image */
            overflow-y: auto;
        }

        .main-content::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(51, 7, 22, 0.46);
            z-index: 1; /* Keeps the overlay below the content */
        }

        .main-content h1 {
            color: rgb(255, 255, 255);
            margin-bottom: 30px;
            font-size: 36px;
            font-weight: bold;
            text-align: center;
            z-index: 3; /* Ensure visibility above the overlay */
            position: relative; /* Required for z-index to apply */
        }

        /* Functionality Grid */
        .functions {
            display: grid;
            grid-template-columns: repeat(3, 1fr); /* Three cards per row */
            gap: 20px;
            position: relative; /* Ensures cards are above the overlay */
            z-index: 2; /* Brings cards above the overlay */
        }

        .function-box {
            background: rgba(236, 95, 144, 0.73);
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            text-align: center;
            padding: 30px 15px;
            color: #fff;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            z-index: 3; /* Ensures cards stay above everything */
        }

        .function-box:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
        }

        .function-box i {
            font-size: 50px;
            margin-bottom: 15px;
            color: #fff;
        }

        .function-box h3 {
            font-size: 20px;
            margin-bottom: 10px;
            font-weight: bold;
        }

        .function-box a {
            text-decoration: none;
            color: #fff;
            background: rgba(255, 255, 255, 0.2);
            padding: 10px 20px;
            border-radius: 8px;
            transition: background 0.3s ease, transform 0.3s ease;
            display: inline-block;
            margin-top: 10px;
        }

        .function-box a:hover {
            background: #fff;
            color: #D81B60;
            transform: scale(1.05);
        }

        /* Footer Styling */
        footer {
            text-align: center;
            background: linear-gradient(135deg, #C2185B, #D81B60);
            color: #fff;
            padding: 10px 0;
            position: fixed;
            bottom: 0;
            width: 100%;
            z-index: 3; /* Ensure visibility above the overlay */
        }

        footer p {
            margin: 0;
            font-size: 14px;
        }
        
        @media (max-width: 1024px) {
            .functions {
                grid-template-columns: repeat(2, 1fr); /* Two cards per row on smaller screens */
            }
        }

        @media (max-width: 576px) {
            .functions {
                grid-template-columns: 1fr; /* One card per row on very small screens */
            }
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .main-content {
                margin-left: 200px;
            }
        }

        @media (max-width: 576px) {
            .main-content {
                margin-left: 0;
                padding: 20px;
            }

            .functions {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div>
        <?php
        // Include the appropriate sidebar based on user role
        $userRole = isset($_SESSION['user_role']) ? $_SESSION['user_role'] : 'sp'; // Default to service provider

        if ($userRole == 'admin') {
            include 'sidebar_admin.php'; // Admin Sidebar
        } else {
            include 'sidebar_sp.php'; // Service Provider Sidebar
        }
        ?>
    </div>

    <div class="main-content">
        <h1>SERVICE PROVIDER DASHBOARD</h1>
        <div class="functions">
            <div class="function-box">
                <i class="fas fa-utensils"></i>
                <h3>Manage Menu</h3>
                 <a href="manage_menu.php?role=<?php echo $userRole; ?>">Edit Menu</a>
            </div>

            <div class="function-box">
                <i class="fas fa-clipboard-list"></i>
                <h3>Manage Orders</h3>
                <a href="manage_orders.php">View Orders</a>
            </div>
            <div class="function-box">
                <i class="fas fa-rupee-sign"></i>
                <h3>Manage Payments</h3>
                <a href="manage_payment.php">Check Payments</a>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2025 Service Provider Dashboard. All rights reserved.</p>
    </footer>
</body>
</html>
