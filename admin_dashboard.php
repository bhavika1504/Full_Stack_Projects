<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
       body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    display: flex;
    height: 100vh;
    background: linear-gradient(135deg, #FCE4EC, #F8BBD0);
}

.main-content {
    margin-left: 250px; 
    flex-grow: 1;
    padding: 20px;
    overflow-y: auto;
}

.main-content h1 {
    color: #D81B60;
    margin-bottom: 20px;
    font-size: 28px;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
}

.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
}

.card {
    background: linear-gradient(135deg, #FFFFFF, #F8BBD0);
    border-radius: 12px;
    text-align: center;
    padding: 20px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card:hover {
    transform: translateY(-8px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
}

.card i {
    font-size: 40px;
    color: #D81B60;
    margin-bottom: 10px;
    transition: transform 0.3s ease;
}

.card:hover i {
    transform: scale(1.2);
}

.card h3 {
    font-size: 18px;
    color: #333;
    margin-bottom: 10px;
}

.card p {
    font-size: 14px;
    color: #555;
}

.card a {
    display: inline-block;
    margin-top: 10px;
    padding: 10px 20px;
    font-size: 14px;
    color: #fff;
    background: #D81B60;
    border-radius: 6px;
    text-decoration: none;
    transition: background 0.3s ease;
}

.card a:hover {
    background: #C2185B;
}

footer {
    text-align: center;
    background: linear-gradient(135deg, #C2185B, #D81B60);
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

@media (max-width: 768px) {
    .main-content {
        margin-left: 200px;
    }
}

@media (max-width: 576px) {
    .main-content {
        margin-left: 0;
    }
}
    </style>
</head>
<body>
    <div>
        <?php include 'sidebar.php'; ?>
    </div>
    <div class="main-content">
        <h1>Admin Dashboard</h1>
        <div class="cards">
            <div class="card">
                <i class="fas fa-clipboard-list"></i>
                <h3>Manage Orders</h3>
                <p>View and process customer orders efficiently.</p>
                <a href="manage_orders.php">Go to Orders</a>
            </div>

            <div class="card">
                <i class="fas fa-utensils"></i>
                <h3>Manage Menu</h3>
                <p>Edit or update the menu for customers.</p>
                <a href="manage_menu.php">Manage Menu</a>
            </div>

            <div class="card">
                <i class="fas fa-calendar-alt"></i>
                <h3>Manage Subscriptions</h3>
                <p>Handle customer subscriptions and plans.</p>
                <a href="manage_subscription.php">View Subscriptions</a>
            </div>

            <div class="card">
                <i class="fas fa-comments"></i>
                <h3>Customer Feedback</h3>
                <p>Read and respond to customer feedback.</p>
                <a href="manage_feedback.php">View Feedback</a>
            </div>

            <div class="card">
                <i class="fas fa-headset"></i>
                <h3>Customer Support</h3>
                <p>Assist customers with their queries and issues.</p>
                <a href="manage_customer_support.php">Support Customers</a>
            </div>
        </div>
    </div>
</body>
</html>
