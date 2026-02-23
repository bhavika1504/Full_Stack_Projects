<?php
require_once 'db_connection.php';

$user_result = $conn->query("SELECT COUNT(*) AS total_users FROM service_provider_reg_mst");
$total_users = $user_result->fetch_assoc()['total_users'] ?? 0;

$order_result = $conn->query("SELECT COUNT(*) AS total_orders FROM order_mst");
$total_orders = $order_result->fetch_assoc()['total_orders'] ?? 0;

$sales_result = $conn->query("SELECT COALESCE(SUM(amount), 0) AS total_sales FROM payment_mst WHERE payment_status = 'Completed'");
$total_sales = $sales_result->fetch_assoc()['total_sales'] ?? 0;

// ✅ Ensure `$customer_chart` is defined before usage
$customer_chart = [
    "labels" => [],
    "data" => []
];

// ✅ Fetch registered customers grouped by month
$customer_pie_query = "SELECT DATE_FORMAT(created_at, '%b') AS month, COUNT(*) AS count 
                       FROM customer_reg_mst 
                       GROUP BY MONTH(created_at) 
                       ORDER BY MONTH(created_at)";
$customer_pie_result = $conn->query($customer_pie_query);

while ($row = $customer_pie_result->fetch_assoc()) {
    $customer_chart["labels"][] = $row['month'];
    $customer_chart["data"][] = $row['count'];
}

// ✅ Fetch sales data grouped by month
$sales_chart = [
    "labels" => [],
    "data" => []
];

$sales_chart_result = $conn->query("SELECT DATE_FORMAT(created_at, '%b') AS month, SUM(amount) AS total 
                                    FROM payment_mst 
                                    WHERE payment_status = 'Completed'
                                    GROUP BY MONTH(created_at) 
                                    ORDER BY MONTH(created_at)");

while ($row = $sales_chart_result->fetch_assoc()) {
    $sales_chart["labels"][] = $row['month'];
    $sales_chart["data"][] = $row['total'];
}

// ✅ Return JSON response
echo json_encode([
    "total_users" => $total_users,
    "total_orders" => $total_orders,
    "total_sales" => $total_sales,
    "customer_chart" => $customer_chart,
    "sales_chart" => $sales_chart
]);

$conn->close();
?>
