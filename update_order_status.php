<?php
include 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["order_id"]) && isset($_POST["status"])) {
    $orderId = $_POST["order_id"];
    $newStatus = $_POST["status"];

    $stmt = $conn->prepare("UPDATE order_mst SET status = ? WHERE order_id = ?");
    $stmt->bind_param("si", $newStatus, $orderId);

    if ($stmt->execute()) {
        echo "success";
    } else {
        echo "error";
    }

    $stmt->close();
    $conn->close();
}
?>
