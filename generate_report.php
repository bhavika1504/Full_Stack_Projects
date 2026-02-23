<?php
require_once 'db_connection.php';

$start_date = $_GET['start_date'] ?? date('Y-m-01');
$end_date = $_GET['end_date'] ?? date('Y-m-d');
$menu_id = $_GET['menu_id'] ?? '';
$customer_id = $_GET['customer_id'] ?? '';
$report_type = $_GET['report_type'] ?? 'sales';

$query = "";
$columns = [];
$conditions = [];
$params = [];
$types = "";

switch ($report_type) {
    case 'sales':
        $query = "SELECT m.menu_name, 
                         CONCAT(p.first_name, ' ', p.last_name) AS provider_name, 
                         SUM(od.quantity) AS quantity_sold, 
                         SUM(od.quantity * od.price) AS total_sales
                  FROM order_items_tbl od
                  JOIN menu_mst m ON od.menu_id = m.menu_id
                  JOIN service_provider_reg_mst p ON m.provider_id = p.provider_id
                  JOIN order_mst o ON od.order_id = o.order_id
                  WHERE o.status = 'Completed'";
        $columns = ['Menu Item', 'Provider', 'Quantity Sold', 'Total Sales (₹)'];
        break;

    case 'customer':
        $query = "SELECT CONCAT(c.first_name, ' ', c.last_name) AS customer_name, 
                         COUNT(o.order_id) AS total_orders, 
                         SUM(od.quantity) AS total_quantity, 
                         SUM(od.quantity * od.price) AS total_spent
                  FROM order_items_tbl od
                  JOIN order_mst o ON od.order_id = o.order_id
                  JOIN customer_mst c ON o.customer_id = c.customer_id
                  WHERE o.status = 'Completed'";
        $columns = ['Customer', 'Total Orders', 'Total Quantity', 'Total Spent (₹)'];
        break;

    default:
        die("Invalid report type");
}

if ($start_date) {
    $conditions[] = "DATE(o.order_date) >= ?";
    $params[] = $start_date;
    $types .= "s";
}
if ($end_date) {
    $conditions[] = "DATE(o.order_date) <= ?";
    $params[] = $end_date;
    $types .= "s";
}
if ($menu_id) {
    $conditions[] = "m.menu_id = ?";
    $params[] = $menu_id;
    $types .= "i";
}
if ($customer_id) {
    $conditions[] = "c.customer_id = ?";
    $params[] = $customer_id;
    $types .= "i";
}

if ($conditions) {
    $query .= " AND " . implode(" AND ", $conditions);
}

$query .= match ($report_type) {
    'sales' => " GROUP BY m.menu_name, provider_name ORDER BY quantity_sold DESC",
    'customer' => " GROUP BY customer_name ORDER BY total_spent DESC",
    default => ""
};

$stmt = $conn->prepare($query);
if ($types) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

header('Content-Type: text/csv');
header("Content-Disposition: attachment; filename=\"{$report_type}_report.csv\"");

$output = fopen('php://output', 'w');
fputcsv($output, $columns);

while ($row = $result->fetch_assoc()) {
    fputcsv($output, array_values($row));
}

fclose($output);
exit();
?>
