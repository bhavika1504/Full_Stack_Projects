<?php
session_start();
include 'db_connection.php';

if (!isset($_SESSION['provider_id'])) {
    echo json_encode(["error" => "Unauthorized"]);
    exit;
}

$provider_id = $_SESSION['provider_id']; 
$response = [];

// Initialize variables
$total_sales = 0;
$total_orders = 0;
$avg_rating = 0;

// Get total sales for the provider
$sales_query = "SELECT DATE(o.order_date) as order_date, SUM(o.total_price) as total_sales 
                FROM order_mst o
                JOIN order_items_tbl oi ON o.order_id = oi.order_id
                JOIN menu_mst m ON oi.menu_id = m.menu_id
                WHERE m.provider_id = ? 
                GROUP BY DATE(o.order_date) 
                ORDER BY order_date ASC;";

$stmt = $conn->prepare($sales_query);
$stmt->bind_param("i", $provider_id);
$stmt->execute();
$result = $stmt->get_result();

$sales_chart = ["labels" => [], "data" => []];

while ($row = $result->fetch_assoc()) {
    $sales_chart["labels"][] = $row["order_date"];
    $sales_chart["data"][] = $row["total_sales"];
}

$response["sales_chart"] = $sales_chart;

// Get today's orders
$today = date('Y-m-d');
$today_orders_query = "SELECT o.order_id, CONCAT(c.first_name,' ',c.last_name) as customer_name, o.total_price 
                       FROM order_mst o
                       JOIN customer_reg_mst c ON o.customer_id = c.customer_id
                       JOIN order_items_tbl oi ON o.order_id = oi.order_id
                       JOIN menu_mst m ON oi.menu_id = m.menu_id
                       WHERE m.provider_id = ? AND DATE(o.order_date) = ?";

$stmt = $conn->prepare($today_orders_query);
$stmt->bind_param("is", $provider_id, $today);
$stmt->execute();
$result = $stmt->get_result();

$today_orders = [];
while ($row = $result->fetch_assoc()) {
    $today_orders[] = $row;
}

$response["today_orders"] = $today_orders;

// Get average rating
$rating_query = "SELECT AVG(r.rating) as avg_rating 
                 FROM reviews r 
                 JOIN menu_mst m ON r.menu_id = m.menu_id 
                 WHERE m.provider_id = ?";

$stmt = $conn->prepare($rating_query);
$stmt->bind_param("i", $provider_id);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $avg_rating = round($row["avg_rating"], 1);
}

$response["avg_rating"] = $avg_rating;

echo json_encode($response);
?>
