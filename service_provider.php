<?php
include 'db_connection.php'; // Include your database connection file

session_start();
if (!isset($_SESSION['provider_id'])) {
    die("Unauthorized Access!");
}
$provider_id = $_SESSION['provider_id']; // Get provider ID from session

// Fetch total sales (sum of total_price from order_mst via order_items_tbl & menu_mst)
$salesQuery = "
    SELECT SUM(o.total_price) AS total_sales 
    FROM order_mst o
    JOIN order_items_tbl oi ON o.order_id = oi.order_id
    JOIN menu_mst m ON oi.menu_id = m.menu_id
    WHERE m.provider_id = $provider_id AND o.status = 'Completed'
";
$salesResult = mysqli_query($conn, $salesQuery);
$salesRow = mysqli_fetch_assoc($salesResult);
$totalSales = $salesRow['total_sales'] ?? 0;

// Fetch total orders (count of orders linked to provider_id)
$ordersQuery = "
    SELECT COUNT(DISTINCT o.order_id) AS total_orders 
    FROM order_mst o
    JOIN order_items_tbl oi ON o.order_id = oi.order_id
    JOIN menu_mst m ON oi.menu_id = m.menu_id
    WHERE m.provider_id = $provider_id
";
$ordersResult = mysqli_query($conn, $ordersQuery);
$ordersRow = mysqli_fetch_assoc($ordersResult);
$totalOrders = $ordersRow['total_orders'] ?? 0;

// Fetch average rating of provider
$ratingQuery = "
    SELECT AVG(rating) AS avg_rating 
    FROM service_provider_reg_mst 
    WHERE provider_id = $provider_id
";
$ratingResult = mysqli_query($conn, $ratingQuery);
$ratingRow = mysqli_fetch_assoc($ratingResult);
$averageRating = round($ratingRow['avg_rating'], 1) ?? "No Ratings Yet";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Tiffins by Naari</title>

    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.7.0/chart.min.js"></script>
    <style>
        body {
            background-color: #f0f2f5;
            display: flex;
            min-height: 100vh;
            margin: 0;
            overflow-x: hidden;
        }

        .main-content {
            margin-left: 280px;
            flex-grow: 1;
            padding: 40px;
            width: calc(100% - 280px);
            transition: all 0.4s ease;
        }

        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            animation: fadeIn 0.8s ease;
        }

        .welcome-greet h1 {
            font-size: 2rem;
            font-weight: 800;
            color: var(--secondary-color);
            margin: 0;
            letter-spacing: -1px;
        }

        .welcome-greet p {
            color: var(--text-muted);
            margin: 5px 0 0;
            font-size: 1.1rem;
        }

        .dashboard-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            padding: 30px;
            border-radius: 24px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.02);
            display: flex;
            align-items: center;
            gap: 20px;
            border: 1px solid rgba(0, 0, 0, 0.03);
            transition: all 0.3s ease;
            animation: slideInUp 0.6s ease forwards;
            opacity: 0;
        }

        .stat-card:nth-child(2) {
            animation-delay: 0.1s;
        }

        .stat-card:nth-child(3) {
            animation-delay: 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
        }

        .stat-icon {
            width: 64px;
            height: 64px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .stat-info h3 {
            font-size: 0.9rem;
            color: var(--text-muted);
            margin: 0 0 5px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .stat-info p {
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--secondary-color);
            margin: 0;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 1.8fr 1fr;
            gap: 25px;
        }

        .glass-card {
            background: white;
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.02);
            border: 1px solid rgba(0, 0, 0, 0.03);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .card-header h2 {
            font-size: 1.25rem;
            font-weight: 700;
            margin: 0;
            color: var(--secondary-color);
        }

        .order-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 12px;
        }

        .order-table th {
            text-align: left;
            padding: 0 20px;
            color: var(--text-light);
            font-size: 0.85rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .order-row {
            background: #f8fafc;
            transition: all 0.2s ease;
        }

        .order-row:hover {
            background: #f1f5f9;
            transform: scale(1.01);
        }

        .order-row td {
            padding: 20px;
            font-weight: 600;
            color: var(--text-main);
        }

        .order-row td:first-child {
            border-radius: 16px 0 0 16px;
        }

        .order-row td:last-child {
            border-radius: 0 16px 16px 0;
        }

        .status-badge {
            padding: 6px 16px;
            border-radius: 10px;
            font-size: 0.85rem;
            font-weight: 700;
        }

        .status-pending {
            background: #fff7ed;
            color: #ea580c;
        }

        .status-completed {
            background: #ecfdf5;
            color: #059669;
        }

        .action-btn {
            background: white;
            border: 1px solid #e2e8f0;
            padding: 8px 16px;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .action-btn:hover {
            border-color: var(--primary-color);
            color: var(--primary-color);
        }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 1200px) {
            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 992px) {
            .main-content {
                margin-left: 0;
                width: 100%;
                padding: 20px;
            }

            .dashboard-stats {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <?php include 'sidebar_sp.php'; ?>

    <main class="main-content">
        <header class="dashboard-header">
            <div class="welcome-greet">
                <h1>Dashboard</h1>
                <p>Welcome back, Kitchen Master! Here's what's happening today.</p>
            </div>
            <div class="header-actions">
                <button class="btn-naari btn-primary btn-sm" onclick="window.location.href='add_menu_sp.php'">
                    <i class="fas fa-plus"></i> Add Menu Item
                </button>
            </div>
        </header>

        <section class="dashboard-stats">
            <div class="stat-card">
                <div class="stat-icon" style="background: var(--primary-light); color: var(--primary-color);">
                    <i class="fas fa-rupee-sign"></i>
                </div>
                <div class="stat-info">
                    <h3>Total Sales</h3>
                    <p>₹<?php echo number_format($totalSales); ?></p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon" style="background: #e0f2fe; color: #0284c7;">
                    <i class="fas fa-shopping-bag"></i>
                </div>
                <div class="stat-info">
                    <h3>Total Orders</h3>
                    <p><?php echo $totalOrders; ?></p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon" style="background: #fef9c3; color: #ca8a04;">
                    <i class="fas fa-star"></i>
                </div>
                <div class="stat-info">
                    <h3>Avg Rating</h3>
                    <p><?php echo $averageRating; ?> ⭐</p>
                </div>
            </div>
        </section>

        <div class="content-grid">
            <section class="glass-card reveal-up">
                <div class="card-header">
                    <h2>Recent Orders</h2>
                    <a href="manage_orders_sp.php" class="text-primary text-decoration-none fw-bold small">View All</a>
                </div>
                <div class="table-responsive">
                    <table class="order-table">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Items</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="order-row">
                                <td>#10293</td>
                                <td>Saada Thali, Mango Lassi</td>
                                <td><span class="status-badge status-pending">Pending</span></td>
                                <td><button class="action-btn"
                                        onclick="window.location.href='manage_orders_sp.php'">Manage</button></td>
                            </tr>
                            <tr class="order-row">
                                <td>#10294</td>
                                <td>Paneer Tikka, Naan</td>
                                <td><span class="status-badge status-completed">Completed</span></td>
                                <td><button class="action-btn"
                                        onclick="window.location.href='manage_orders_sp.php'">Manage</button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="glass-card reveal-up animate-delay-1">
                <div class="card-header">
                    <h2>Recent Updates</h2>
                </div>
                <div class="update-list">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="p-3 rounded-4 bg-light text-primary">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">New Subscription</h6>
                            <p class="small text-muted mb-0">Rohan Shah joined Monthly Plan</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="p-3 rounded-4 bg-light text-warning">
                            <i class="fas fa-star"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">New Review</h6>
                            <p class="small text-muted mb-0">5★ received for Veg Thali</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div class="p-3 rounded-4 bg-light text-success">
                            <i class="fas fa-receipt"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Payment Received</h6>
                            <p class="small text-muted mb-0">₹1,250 received for Order #10290</p>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Intersection Observer for Reveal Animations
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) entry.target.classList.add('active');
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.reveal-up').forEach(el => observer.observe(el));
    </script>
</body>

</html>