<?php
include_once('db_connection.php');

// Check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $itemIds = $_POST['item-id'];
    $itemNames = $_POST['item-name'];
    $prices = $_POST['price'];
    $availabilities = $_POST['availability'];
    $descriptions = $_POST['description'];

    // Loop through each item and update its details
    foreach ($itemIds as $index => $id) {
        $name = $itemNames[$index];
        $price = $prices[$index];
        $availability = $availabilities[$index];
        $description = $descriptions[$index];

        $sql = "UPDATE menu_items 
                SET item_name = ?, price = ?, availability = ?, description = ? 
                WHERE item_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('sdssi', $name, $price, $availability, $description, $id);
        $stmt->execute();
    }

    // Close the connection and redirect
    $stmt->close();
    $conn->close();
    header('Location: manage_menu.php'); // Redirect after successful update
    exit();
}
?>
