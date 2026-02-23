<?php
session_start();
require_once 'db_connection.php';

if (isset($_GET['menu_id'])) {
    $menuId = intval($_GET['menu_id']);

    // Get current status
    $statusQuery = "SELECT status FROM menu_mst WHERE menu_id = $menuId";
    $result = $conn->query($statusQuery);
    $row = $result->fetch_assoc();
    $newStatus = ($row['status'] === 'Active') ? 'Inactive' : 'Active';

    // Update status
    $update = "UPDATE menu_mst SET status = '$newStatus' WHERE menu_id = $menuId";
    if ($conn->query($update)) {
        echo "<script>alert('Menu status changed to $newStatus!'); window.location.href='manage_menu_sp.php?user=" . $_GET['user'] . "';</script>";
    } else {
        echo "<script>alert('Error updating status'); window.location.href='manage_menu_sp.php?user=" . $_GET['user'] . "';</script>";
    }
}
?>
