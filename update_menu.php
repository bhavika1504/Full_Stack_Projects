<?php
session_start();
include 'db_connection.php';

$menu_id = isset($_GET['menu_id']) ? intval($_GET['menu_id']) : 0;

if ($menu_id > 0) {
    // Fetch menu details
    $menu_query = "SELECT * FROM menu_mst WHERE menu_id = ?";
    $stmt = $conn->prepare($menu_query);
    $stmt->bind_param("i", $menu_id);
    $stmt->execute();
    $menu_result = $stmt->get_result();
    $menu = $menu_result->fetch_assoc();

    // Fetch menu items
    $items_query = "SELECT mi.* FROM menu_items mi 
                    JOIN menu_to_items mti ON mi.item_id = mti.item_id 
                    WHERE mti.menu_id = ? ORDER BY mi.item_id ASC";
    $stmt = $conn->prepare($items_query);
    $stmt->bind_param("i", $menu_id);
    $stmt->execute();
    $items_result = $stmt->get_result();

    // Fetch total menu price
    $price_query = "SELECT SUM(mi.price) AS total_price 
                    FROM menu_items mi
                    JOIN menu_to_items mti ON mi.item_id = mti.item_id
                    WHERE mti.menu_id = ?";
    $stmt = $conn->prepare($price_query);
    $stmt->bind_param("i", $menu_id);
    $stmt->execute();
    $price_result = $stmt->get_result();
    $price_row = $price_result->fetch_assoc();
    $menu_price = $price_row ? $price_row['total_price'] : 0;

    // Fetch all providers
    $providers_query = "SELECT provider_id, CONCAT(first_name, ' ', last_name) AS provider_name FROM service_provider_reg_mst";
    $providers_result = $conn->query($providers_query);

} else {
    echo "<p style='color: red; text-align: center;'>Invalid Menu ID.</p>";
    exit;
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $menu_name = $_POST['menu_name'];
    $provider_id = intval($_POST['provider_id']);

    if (!empty($_FILES['menu_image']['name'])) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        if (!in_array($_FILES['menu_image']['type'], $allowed_types)) {
            echo "<p style='color: red;'>Invalid file type. Only JPG, PNG, and GIF allowed.</p>";
            exit;
        }

        $image_name = time() . "_" . basename($_FILES['menu_image']['name']);
        $target_path = "images/menu_images/" . $image_name;
        move_uploaded_file($_FILES['menu_image']['tmp_name'], $target_path);

        $update_menu = "UPDATE menu_mst SET menu_name = ?, menu_image = ?, provider_id = ? WHERE menu_id = ?";
        $stmt = $conn->prepare($update_menu);
        $stmt->bind_param("ssii", $menu_name, $image_name, $provider_id, $menu_id);
    } else {
        $update_menu = "UPDATE menu_mst SET menu_name = ?, provider_id = ? WHERE menu_id = ?";
        $stmt = $conn->prepare($update_menu);
        $stmt->bind_param("sii", $menu_name, $provider_id, $menu_id);
    }

    if ($stmt->execute()) {
        echo "<script>alert('Menu Updated Successfully!'); window.location.href='manage_menu.php';</script>";
        exit;
    } else {
        echo "<p style='color: red;'>Failed to update menu. Please try again.</p>";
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
    $userType = isset($_GET['user']) ? $_GET['user'] : 'admin';
    include $userType === 'admin' ? 'sidebar.php' : 'sidebar_sp.php';
    ?>
</header>

<div class="container">
    <h1 id="title1">UPDATE MENU DETAILS</h1>
    
    <form action="" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="menu_id" value="<?= htmlspecialchars($menu['menu_id']) ?>">
        
        <div class="menu-details">
            <label>Menu Name:</label>
            <input type="text" name="menu_name" value="<?= htmlspecialchars($menu['menu_name']) ?>" required>

            <label>Current Image:</label>
            <img src="images/menu_images/<?= htmlspecialchars($menu['menu_image']) ?>" alt="Menu Image" width="150">

            <label>Upload New Image:</label>
            <input type="file" name="menu_image">

            <label>Menu Price:</label>
            <input type="text" name="menu_price" value="Rs. <?= number_format($menu_price, 2) ?>" readonly>

            <label>Select Provider:</label>
            <select name="provider_id" required>
                <option value="">-- Select Provider --</option>
                <?php while ($provider = $providers_result->fetch_assoc()): ?>
                    <option value="<?= $provider['provider_id'] ?>" 
                        <?= isset($menu['provider_id']) && $menu['provider_id'] == $provider['provider_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($provider['provider_name']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="button-container">
            <button type="submit" class="styled-button">Update Menu</button>

            <a href="update_menu_items.php?menu_id=<?= $menu['menu_id'] ?>" class="update-menu-items">
                Update Menu Items
            </a>

            <a href="manage_menu.php" class="view-menu-link">View Existing Menu</a>
        </div>
    </form>
</div>

<footer>
    <p>&copy; 2024 Tiffins by Naari. All rights reserved.</p>
</footer>

</body>
</html>
