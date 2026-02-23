<?php
include 'db_connection.php';

if (isset($_GET['item_id'])) {
    $item_id = intval($_GET['item_id']);


    $sql_item_details = "SELECT price, availability, description 
                         FROM menu_items 
                         WHERE item_id = $item_id";
    $result = $conn->query($sql_item_details);

    if ($result && $result->num_rows > 0) {
        $data = $result->fetch_assoc();
        echo json_encode([
            'price' => $data['price'],
            'availability' => $data['availability'], // Return raw value (0/1)
            'description' => $data['description']
        ]);
    } else {
        echo json_encode([]);
    }
    exit;
}
?>
