<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports Dashboard</title>

    <style>
        body { 
            font-family: 'Poppins', sans-serif; 
            background: #f4f4f4; 
            text-align: center;
            margin: 0; 
            padding: 0;
            color: #333;
        }

        .report-container { 
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 50px; 
            margin-left: 100px;
            padding: 50px;
            max-width: 1000px;
        }

        .report-box { 
            padding: 30px; 
            background-color: white;
            text-align: center;
            border-radius: 10px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            margin-left:140px;
            width: 200px;
            transition: 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border: 1px solid #ddd;
        }

        .report-box:hover { 
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
        }

        .report-box i { 
            font-size: 30px;
            margin-bottom: 10px;
            color: #ff6a88;
        }

        .report-desc {
            font-size: 14px;
            font-weight: normal;
            color: #666;
            margin-top: 8px;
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
    <?php include 'sidebar.php'; ?>
    
    <div class="report-container">
    
        <div class="report-box" onclick="location.href='sales_report.php'">
            <i class="fas fa-chart-line"></i>
            <div>Sales Report</div>
            <div class="report-desc">Analyze sales trends and performance</div>
        </div>
        <div class="report-box" onclick="location.href='orders_report.php'">
            <i class="fas fa-shopping-cart"></i>
            <div>Orders Report</div>
            <div class="report-desc">View and manage order details</div>
        </div>
        <div class="report-box" onclick="location.href='provider_performance_report.php'">
            <i class="fas fa-credit-card"></i>
            <div>Service Provider Performance Report</div>
            <div class="report-desc">Track performance of service provider</div>
        </div>
        <div class="report-box" onclick="location.href='customers_report.php'">
            <i class="fas fa-users"></i>
            <div>Customer Report</div>
            <div class="report-desc">Monitor customer activity and insights</div>
        </div>
        <div class="report-box" onclick="location.href='subscriptions_report.php'">
            <i class="fas fa-calendar-alt"></i>
            <div>Subscription Report</div>
            <div class="report-desc">Analyze subscription-based users</div>
        </div>
        <div class="report-box" onclick="location.href='feedback_report.php'">
            <i class="fas fa-comment-dots"></i>
            <div>Feedback Report</div>
            <div class="report-desc">Review customer feedback and ratings</div>
        </div>
        <div class="report-box" onclick="location.href='support_report.php'">
            <i class="fas fa-phone"></i>
            <div>Support Report</div>
            <div class="report-desc">Track customer support interactions</div>
        </div>
    </div>
    <footer>
        <p>Tiffins By Naari</p>
    </footer>
    <script src="https://kit.fontawesome.com/YOUR_KIT_ID.js" crossorigin="anonymous"></script>
</body>
</html>
