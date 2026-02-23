<?php
require_once 'db_connection.php';

$start_date = $_GET['start_date'] ?? date('Y-m-01');
$end_date = $_GET['end_date'] ?? date('Y-m-d');
$menu_id = $_GET['menu_id'] ?? '';

$query = "SELECT m.menu_name, 
                 CONCAT(p.first_name, ' ', p.last_name) AS provider_name, 
                 SUM(od.quantity) AS quantity_sold, 
                 SUM(od.quantity * od.price) AS total_sales
          FROM order_items_tbl od
          JOIN menu_mst m ON od.menu_id = m.menu_id
          JOIN service_provider_reg_mst p ON m.provider_id = p.provider_id
          JOIN order_mst o ON od.order_id = o.order_id
          WHERE o.status = 'Completed'";

$conditions = [];
$params = [];
$types = "";

if (!empty($start_date)) {
    $conditions[] = "DATE(o.order_date) >= ?";
    $params[] = $start_date;
    $types .= "s";
}
if (!empty($end_date)) {
    $conditions[] = "DATE(o.order_date) <= ?";
    $params[] = $end_date;
    $types .= "s";
}
if (!empty($menu_id)) {
    $conditions[] = "m.menu_id = ?";
    $params[] = $menu_id;
    $types .= "i";
}

if ($conditions) {
    $query .= " AND " . implode(" AND ", $conditions);
}
$query .= " GROUP BY m.menu_name, provider_name ORDER BY quantity_sold DESC";

$stmt = $conn->prepare($query);
if ($types) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="sales_report.csv"');

$output = fopen('php://output', 'w');
fputcsv($output, ['Menu Item', 'Provider', 'Quantity Sold', 'Total Sales (₹)']);

while ($row = $result->fetch_assoc()) {
    fputcsv($output, [$row['menu_name'], $row['provider_name'], $row['quantity_sold'], $row['total_sales']]);
}
fclose($output);
exit();
?>
