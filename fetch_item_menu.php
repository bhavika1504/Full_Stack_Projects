<?php
include_once "db_connection.php";

header('Content-Type: application/json');
error_reporting(0); // Disable error display in JSON output
ini_set('display_errors', 0);

// Ensure no unwanted output
ob_clean();
ob_start();

if (!isset($_GET['item_id']) || !is_numeric($_GET['item_id'])) {
    echo json_encode(["error" => "Invalid request"]);
    exit();
}

$item_id = intval($_GET['item_id']);
$sql = "SELECT price, description FROM menu_items WHERE item_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $item_id);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    echo json_encode(["price" => $row['price'], "description" => $row['description']]);
} else {
    echo json_encode(["error" => "Item not found"]);
}

ob_end_flush();
exit();
