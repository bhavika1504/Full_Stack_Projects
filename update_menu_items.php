<?php 
session_start();
include 'db_connection.php';

// Get the menu_id from the URL
$menu_id = isset($_GET['menu_id']) ? intval($_GET['menu_id']) : 0;

if ($menu_id <= 0) {
    echo "<script>alert('Invalid menu ID!'); window.location.href='manage_menu.php';</script>";
    exit;
}

// Fetch only items linked to the selected menu
$items_query = "SELECT mi.* FROM menu_items mi 
                JOIN menu_to_items mti ON mi.item_id = mti.item_id 
                WHERE mti.menu_id = ? 
                ORDER BY mi.item_id ASC";

$stmt = $conn->prepare($items_query);
$stmt->bind_param("i", $menu_id);
$stmt->execute();
$items_result = $stmt->get_result();

// Handle item update
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach ($_POST['item_id'] as $index => $item_id) {
        $item_name = mysqli_real_escape_string($conn, $_POST['item_name'][$index]);
        $description = mysqli_real_escape_string($conn, $_POST['description'][$index]);
        $price = floatval($_POST['price'][$index]);
        $availability = isset($_POST['availability'][$item_id]) ? $_POST['availability'][$item_id] : 'NO';

        // Update only linked menu items
        $update_query = "UPDATE menu_items SET 
                        item_name = ?, 
                        description = ?, 
                        price = ?, 
                        availability = ? 
                        WHERE item_id = ?";

        $stmt = $conn->prepare($update_query);
        $stmt->bind_param("ssdsi", $item_name, $description, $price, $availability, $item_id);
        $stmt->execute();
    }

    // Success message & redirect
    echo "<script>alert('Menu Items Updated Successfully!'); window.location.href='update_menu.php?menu_id=$menu_id';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Menu Items</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/update_menu_ad.css">
</head>
<body>
<?php include 'sidebar.php';?>
<div class="menu-items">
    <h1>Update Menu Items Details</h1>
    
    <form action="" method="POST">
        <table>
            <thead>
                <tr>
                    <th>Item Name</th>
                    <th>Description</th>
                    <th>Price</th>
                    <th>Availability</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($item = $items_result->fetch_assoc()) { ?>
                    <tr>
                        <input type="hidden" name="item_id[]" value="<?= htmlspecialchars($item['item_id']) ?>">
                        
                        <td>
                            <input type="text" name="item_name[]" value="<?= htmlspecialchars($item['item_name']) ?>" required>
                        </td>
                        <td>
                            <textarea name="description[]" required><?= htmlspecialchars($item['description']) ?></textarea>
                        </td>
                        <td>
                            <input type="number" step="0.01" name="price[]" value="<?= htmlspecialchars($item['price']) ?>" required>
                        </td>
                        <td>
                            <select name="availability[<?= $item['item_id'] ?>]" required>
                                <option value="YES" <?= $item['availability'] == 'YES' ? 'selected' : '' ?>>YES</option>
                                <option value="NO" <?= $item['availability'] == 'NO' ? 'selected' : '' ?>>NO</option>
                            </select>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </form>

    <div class="button-container-items">
    <button type="submit" class="update-btn">Update Items</button>
    <a href="update_menu.php?menu_id=<?= $menu_id ?>" class="back-btn">BACK</a>
</div>

</div>
<footer>
    <p>Tiffins By Naari</p>
</footer>
</body>
</html>
