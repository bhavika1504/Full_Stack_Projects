<?php
include_once('db_connection.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $menuName = trim($_POST['menu-name']);
    $providerId = intval($_POST['provider-id']);
    $imagePath = "";
    
    // Handle image upload
    if (isset($_FILES['menu-image']) && $_FILES['menu-image']['error'] == 0) {
        $targetDir = "images/menu_images/";
        $fileName = time() . '_' . basename($_FILES["menu-image"]["name"]);
        $imagePath = $targetDir . preg_replace("/[^a-zA-Z0-9._-]/", "", $fileName);
        move_uploaded_file($_FILES["menu-image"]["tmp_name"], $imagePath);
    }
    
    // Insert menu into database
    $sql = "INSERT INTO menu_mst (menu_name, provider_id, menu_image) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sis", $menuName, $providerId, $imagePath);
    if ($stmt->execute()) {
        $menuId = $stmt->insert_id;

        // Insert selected menu items
        if (!empty($_POST['item-name'])) {
            foreach ($_POST['item-name'] as $itemId) {
                if ($itemId == "custom") {
                    // Insert new custom item
                    $customName = trim($_POST['custom-item-name']);
                    $customPrice = floatval($_POST['custom-item-price']);
                    $customDesc = trim($_POST['custom-item-desc']);
                    
                    $sql = "INSERT INTO menu_items (item_name, price, description, provider_id) VALUES (?, ?, ?, ?)";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("sdsi", $customName, $customPrice, $customDesc, $providerId);
                    $stmt->execute();
                    $itemId = $stmt->insert_id;
                }
                
                $sql = "INSERT INTO menu_to_items (menu_id, item_id) VALUES (?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ii", $menuId, $itemId);
                $stmt->execute();
            }
        }
        
        echo "<script>alert('Menu added successfully!');</script>";
    } else {
        echo "<script>alert('Error adding menu');</script>";
    }
}

// Fetch menu items
$sql = "SELECT item_id, item_name FROM menu_items";
$result = $conn->query($sql);
$itemOptions = '<option value="custom">Add New Item</option>';
while ($row = $result->fetch_assoc()) {
    $itemOptions .= "<option value='{$row['item_id']}'>{$row['item_name']}</option>";
}

// Fetch service providers
$sql = "SELECT provider_id, CONCAT(first_name,' ',last_name) as provider_name FROM service_provider_reg_mst";
$result = $conn->query($sql);
$providerOptions = '';
while ($row = $result->fetch_assoc()) {
    $providerOptions .= "<option value='{$row['provider_id']}'>{$row['provider_name']}</option>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADD MENU</title>
    <link rel="stylesheet" href="css/add_menu.css">
    <script>
        function toggleCustomItemFields(select) {
            let customFields = document.getElementById('custom-item-fields');
            if (select.value === "custom") {
                customFields.style.display = 'block';
            } else {
                customFields.style.display = 'none';
            }
        }
    </script>
</head>
<body>
<header>
<?php include 'sidebar.php'; ?>
</header>

<div class="container">
    <h1>ADD MENU</h1>
    <form action="" method="POST" enctype="multipart/form-data">
        <div class="menu-details">
            <h2>Menu Details</h2>
            <label for="menu-name">Menu Name:</label>
            <input type="text" id="menu-name" name="menu-name" required>

            <label for="provider-id">Select Provider:</label>
            <select id="provider-id" name="provider-id" required>
                <option value="">Choose Provider</option>
                <?php echo $providerOptions; ?>
            </select>

            <label for="menu-image">Upload Image:</label>
            <input type="file" id="menu-image" name="menu-image" accept="image/*" required>
        </div>

        <div class="menu-items">
            <h2>Menu Items</h2>
            <label for="item-name">Select Item:</label>
            <select name="item-name[]" id="item-name" onchange="toggleCustomItemFields(this)" required>
                <option value="">Select an Item</option>
                <?php echo $itemOptions; ?>
            </select>
            
            <div id="custom-item-fields" style="display: none;">
                <h3>New Item Details</h3>
                <label for="custom-item-name">Item Name:</label>
                <input type="text" name="custom-item-name">
                
                <label for="custom-item-price">Price:</label>
                <input type="number" name="custom-item-price" step="0.01">
                
                <label for="custom-item-desc">Description:</label>
                <textarea name="custom-item-desc"></textarea>
            </div>
        </div>

        <div class="submit-section">
            <button type="submit">ADD MENU</button>
        </div>
    </form>
</div>

<footer>
    <p>&copy; 2024 Tiffins by Naari. All rights reserved.</p>
</footer>
</body>
</html>
