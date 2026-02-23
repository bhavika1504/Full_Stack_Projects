<?php
session_start();
include 'db_connection.php';

$menuQuery = "SELECT * FROM menu_mst";
$menuResult = $conn->query($menuQuery);

echo "<h1>Debug Menu</h1>";
if ($menuResult->num_rows > 0) {
    echo "<ul>";
    while ($row = $menuResult->fetch_assoc()) {
        echo "<li>" . $row['menu_name'] . " - " . $row['menu_image'] . "</li>";
    }
    echo "</ul>";
} else {
    echo "No menus found.";
}
?>