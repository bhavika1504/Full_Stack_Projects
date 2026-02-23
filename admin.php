<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Tiffins by Naari</title>

    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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
            color: white;
        }

        .stat-info h3 {
            font-size: 0.9rem;
            color: var(--text-muted);
            margin: 0 0 5px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .stat-value {
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--secondary-color);
            margin: 0;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 25px;
        }

        .glass-card {
            background: white;
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.02);
            border: 1px solid rgba(0, 0, 0, 0.03);
            animation: fadeIn 1s ease;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .card-header h2 {
            font-size: 1.25rem;
            font-weight: 800;
            margin: 0;
            color: var(--secondary-color);
            display: flex;
            align-items: center;
            gap: 12px;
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
            .dashboard-grid {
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

    <?php include 'sidebar.php'; ?>

    <main class="main-content">
        <header class="dashboard-header">
            <div class="welcome-greet">
                <h1>Admin Dashboard</h1>
                <p>Overview of the tiffinsByNaari ecosystem.</p>
            </div>
            <div class="header-actions">
                <a href="change_password.php" class="btn-naari btn-secondary btn-sm">
                    <i class="fas fa-key"></i> Security
                </a>
            </div>
        </header>

        <section class="dashboard-stats">
            <div class="stat-card">
                <div class="stat-icon" style="background: var(--primary-gradient); box-shadow: var(--shadow-primary);">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-info">
                    <h3>Providers</h3>
                    <div class="stat-value" id="userCount">...</div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon" style="background: var(--accent-gradient); box-shadow: var(--shadow-accent);">
                    <i class="fas fa-shopping-bag"></i>
                </div>
                <div class="stat-info">
                    <h3>Total Orders</h3>
                    <div class="stat-value" id="orderCount">...</div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon"
                    style="background: linear-gradient(135deg, #03a9f4 0%, #4fc3f7 100%); box-shadow: 0 8px 20px rgba(3, 169, 244, 0.3);">
                    <i class="fas fa-wallet"></i>
                </div>
                <div class="stat-info">
                    <h3>Revenue</h3>
                    <div class="stat-value" id="salesCount">...</div>
                </div>
            </div>
        </section>

        <div class="dashboard-grid">
            <section class="glass-card">
                <div class="card-header">
                    <h2><i class="fas fa-chart-line text-primary"></i> Sales Overview</h2>
                </div>
                <canvas id="salesChart" height="250"></canvas>
            </section>

            <section class="glass-card">
                <div class="card-header">
                    <h2><i class="fas fa-pie-chart text-accent"></i> Customers</h2>
                </div>
                <canvas id="customerPieChart" height="350"></canvas>
            </section>
        </div>
    </main>

    <script>
        let customerPieChartInstance = null;
        let salesChartInstance = null;

        async function fetchDashboardData() {
            try {
                const response = await fetch('fetch_dashboard_data.php');
                const data = await response.json();

                document.getElementById('userCount').innerText = data.total_users;
                document.getElementById('orderCount').innerText = data.total_orders;
                document.getElementById('salesCount').innerText = "₹" + data.total_sales;

                if (data.customer_chart && data.customer_chart.labels.length > 0) {
                    updateCustomerPieChart(data.customer_chart);
                }
                if (data.sales_chart && data.sales_chart.labels.length > 0) {
                    updateSalesChart(data.sales_chart);
                }

            } catch (error) {
                console.error("Error fetching dashboard data:", error);
            }
        }

        function updateCustomerPieChart(customerData) {
            const ctx = document.getElementById('customerPieChart').getContext('2d');
            if (customerPieChartInstance) customerPieChartInstance.destroy();

            customerPieChartInstance = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: customerData.labels,
                    datasets: [{
                        data: customerData.data,
                        backgroundColor: ['#E91E63', '#FF8A65', '#2D3436', '#C2185B', '#FCE4EC'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    cutout: '70%',
                    plugins: { legend: { position: 'bottom' } }
                }
            });
        }

        function updateSalesChart(salesData) {
            const ctx = document.getElementById("salesChart").getContext('2d');
            if (salesChartInstance) salesChartInstance.destroy();

            salesChartInstance = new Chart(ctx, {
                type: "line",
                data: {
                    labels: salesData.labels,
                    datasets: [{
                        label: "Sales (₹)",
                        data: salesData.data,
                        borderColor: "#E91E63",
                        backgroundColor: "rgba(233, 30, 99, 0.1)",
                        fill: true,
                        tension: 0.4,
                        borderWidth: 3,
                        pointBackgroundColor: "#E91E63",
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' } },
                        x: { grid: { display: false } }
                    },
                    plugins: { legend: { display: false } }
                }
            });
        }

        fetchDashboardData();
    </script>
</body>

</html>