<?php
include 'db_connection.php';

if (isset($_GET['menu_id'])) {
    $menu_id = intval($_GET['menu_id']);

    $query = "SELECT mi.item_name, mi.price, mi.item_image 
              FROM menu_items mi
              JOIN menu_to_items mt ON mi.item_id = mt.item_id
              WHERE mt.menu_id = $menu_id";

    $result = $conn->query($query);

    if ($result && $result->num_rows > 0) {
        echo '<div style="display: flex; flex-direction: column; gap: 15px; animation: fadeIn 0.5s ease;">';
        while ($item = $result->fetch_assoc()) {
            echo '
            <div style="display: flex; align-items: center; gap: 15px; padding: 15px; background: rgba(0,0,0,0.02); border-radius: 20px; border: 1px solid rgba(0,0,0,0.03);">
                <img src="images/item_images/' . htmlspecialchars($item['item_image']) . '" 
                     style="width: 50px; height: 50px; border-radius: 12px; object-fit: cover;" 
                     onerror="this.src=\'images/logo.png\'">
                <div style="flex-grow: 1;">
                    <h4 style="margin: 0; font-size: 1rem; font-weight: 700; color: var(--secondary-color);">' . htmlspecialchars($item['item_name']) . '</h4>
                    <p style="margin: 0; font-size: 0.85rem; color: var(--text-muted);">Freshly prepared</p>
                </div>
                <div style="font-weight: 800; color: var(--primary-color);">₹' . number_format($item['price'], 0) . '</div>
            </div>';
        }
        echo '</div>';
    } else {
        echo '<p class="text-center p-4 text-muted">No items found for this menu.</p>';
    }
}
?>