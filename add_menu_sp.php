<?php
session_start(); // Start the session
include_once('db_connection.php');

if (!isset($_SESSION['provider_id'])) {
    echo "<script>alert('Unauthorized Access! Please login first.'); window.location.href='login.php';</script>";
    exit();
}

$providerId = $_SESSION['provider_id']; // Fetch provider_id from session

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['menu-name'])) {
    $menuName = trim($_POST['menu-name']);
    $imageName = ""; // Variable to store only the image name
    
    // Handle image upload
    if (isset($_FILES['menu-image']) && $_FILES['menu-image']['error'] == 0) {
        $targetDir = "images/menu_images/";
        $fileName = time() . '_' . basename($_FILES["menu-image"]["name"]);
        $imageName = preg_replace("/[^a-zA-Z0-9._-]/", "", $fileName); // Keep only safe characters
        move_uploaded_file($_FILES["menu-image"]["tmp_name"], $targetDir . $imageName);
    }
    
    // Insert menu into the database (Storing Only the Image Name)
    $sql = "INSERT INTO menu_mst (menu_name, provider_id, menu_image) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sis", $menuName, $providerId, $imageName);

    if ($stmt->execute()) {
        $menuId = $stmt->insert_id;
        header("Location: add_menu_items_sp.php?menu_id=$menuId&menu_name=" . urlencode($menuName));
        exit();
    } else {
        echo "<script>alert('Error adding menu');</script>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADD MENU</title>
    <link rel="stylesheet" href="css/add_menu.css">
</head>
<body>
<header>
<?php include 'sidebar_sp.php'; ?>
</header>

<div class="container">
    <h1>ADD MENU DETAILS</h1>
    <form action="" method="POST" enctype="multipart/form-data">
        <div class="menu-details">
            <label for="menu-name">Menu Name:</label>
            <input type="text" id="menu-name" name="menu-name" required>

            <label for="menu-image">Upload Image:</label>
            <input type="file" id="menu-image" name="menu-image" accept="image/*" required>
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
