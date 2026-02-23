<?php
include_once "db_connection.php";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['save_menu_items'])) {
    $menu_id = isset($_POST['menu_id']) ? intval($_POST['menu_id']) : 0;
    $menu_items = isset($_POST['menu_item']) ? $_POST['menu_item'] : [];

    if ($menu_id === 0 || empty($menu_items)) {
        header("Location: add_menu_items.php?menu_id=$menu_id&error=Invalid Data");
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO menu_to_items (menu_id, item_id) VALUES (?, ?)");

    foreach ($menu_items as $item_id) {
        $item_id = intval($item_id);
        if ($item_id > 0) {
            $stmt->bind_param("ii", $menu_id, $item_id);
            $stmt->execute();
        }
    }

    header("Location: manage_menu.php?menu_id=$menu_id&success=1");
    exit();
}
?>
