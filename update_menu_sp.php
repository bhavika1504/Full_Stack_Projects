<?php
session_start();
include 'db_connection.php';

$menu_id = isset($_GET['menu_id']) ? intval($_GET['menu_id']) : 0;

if ($menu_id > 0) {
    // Fetch menu details
    $menu_query = "SELECT * FROM menu_mst WHERE menu_id = $menu_id";
    $menu_result = mysqli_query($conn, $menu_query);
    $menu = mysqli_fetch_assoc($menu_result);

    // Fetch menu items using the menu_to_items table
    $items_query = "SELECT mi.* FROM menu_items mi 
                    JOIN menu_to_items mti ON mi.item_id = mti.item_id 
                    WHERE mti.menu_id = $menu_id ORDER BY mi.item_id ASC";
    $items_result = mysqli_query($conn, $items_query);

    // Fetch menu price from session
    $menu_price = isset($_SESSION['menu_prices'][$menu_id]) ? $_SESSION['menu_prices'][$menu_id] : 0;
} else {
    echo "<p style='color: red; text-align: center;'>Invalid Menu ID.</p>";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $menu_id = $_POST['menu_id'];
    $menu_name = $_POST['menu_name'];

    if (!empty($_FILES['menu_image']['name'])) {
        $image_name = time() . "_" . basename($_FILES['menu_image']['name']);
        $target_path = "images/menu_images/" . $image_name;
        move_uploaded_file($_FILES['menu_image']['tmp_name'], $target_path);

        $update_menu = "UPDATE menu_mst SET menu_name = '$menu_name', menu_image = '$image_name' WHERE menu_id = $menu_id";
    } else {
        $update_menu = "UPDATE menu_mst SET menu_name = '$menu_name' WHERE menu_id = $menu_id";
    }
    mysqli_query($conn, $update_menu);


    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        foreach ($_POST['item_id'] as $index => $item_id) {
            $item_name = $_POST['item_name'][$index];
            $description = $_POST['description'][$index];
            $price = $_POST['price'][$index];
    
            // Fetch availability properly using item_id
            $availability = isset($_POST['availability'][$item_id]) ? $_POST['availability'][$item_id] : 'NO';
    
            $update_item = "UPDATE menu_items SET 
                            item_name = '$item_name', 
                            description = '$description', 
                            price = '$price', 
                            availability = '$availability' 
                            WHERE item_id = $item_id";
    
            mysqli_query($conn, $update_item);
        }
    }
    
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Menu</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/update_menu.css">
</head>
<body>

<header>
    <?php
    
    include 'sidebar_sp.php';
    ?>
</header>

<div class="container">
    <h1 id="title1">UPDATE MENU</h1>
    
    <!-- Menu Details Section -->
    <form action="" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="menu_id" value="<?= $menu['menu_id'] ?>">
        
        <div class="menu-details">
            <h2>Menu Details</h2>
            <label>Menu Name:</label>
            <input type="text" name="menu_name" value="<?= $menu['menu_name'] ?>" required>

            <label>Current Image:</label>
            <img src="images/menu_images/<?= htmlspecialchars($menu['menu_image']) ?>" alt="Menu Image" width="150">

            <label>Upload New Image:</label>
            <input type="file" name="menu_image">

            <label>Menu Price:</label>
            <input type="text" name="menu_price" value="Rs. <?= number_format($menu_price, 2) ?>" readonly>
        </div>

        <!-- Menu Items Details -->
        <!-- Menu Items Details -->
<div class="menu-items">
    <h2>Menu Items Details</h2>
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
            <?php while ($item = mysqli_fetch_assoc($items_result)) { ?>
                <tr>
                    <input type="hidden" name="item_id[]" value="<?= $item['item_id'] ?>">
                    
                    <td>
                        <input type="text" name="item_name[]" value="<?= $item['item_name'] ?>" required>
                    </td>
                    <td>
                        <textarea name="description[]" required><?= $item['description'] ?></textarea>
                    </td>
                    <td>
                        <input type="number" name="price[]" value="<?= $item['price'] ?>" required>
                    </td>
                    <td>
                        <select name="availability[<?= $item['item_id'] ?>]" required>
                            <option>SELECT</option>
                            <option value="YES" <?= $item['availability'] == 'YES' ? 'selected' : '' ?>>YES</option>
                            <option value="NO" <?= $item['availability'] == 'NO' ? 'selected' : '' ?>>NO</option>
                        </select>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
<div class="button-container">
    <button type="submit" class="update-menu-items">Update Menu</button>
    <button class="view-menu-link" onclick="window.location.href='manage_menu_sp.php'">View Existing Menu</button>
</div>
</form>


</div>

<footer>
    <p>&copy; 2024 Tiffins by Naari. All rights reserved.</p>
</footer>

</body>
</html>