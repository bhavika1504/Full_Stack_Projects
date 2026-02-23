<?php
session_start();
include 'db_connection.php';

if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['issue_id'])) {
    $issue_id = $_POST['issue_id'];
    $customer_id = $_SESSION['customer_id'];

    $delete_query = "DELETE FROM issue_mst WHERE issue_id = ? AND customer_id = ?";
    $stmt = $conn->prepare($delete_query);
    $stmt->bind_param("ii", $issue_id, $customer_id);

    if ($stmt->execute()) {
        $_SESSION['message'] = "Query deleted successfully.";
    } else {
        $_SESSION['message'] = "Error deleting query.";
    }

    header("Location: support.php");
    exit();
}
?>
