<?php
session_start();
include 'db_connection.php'; // Ensure DB connection is included

// Get menu_id from URL
$menu_id = isset($_GET['menu_id']) ? intval($_GET['menu_id']) : 0;
$userType = isset($_GET['user']) ? $_GET['user'] : 'admin';

// Fetch menu items for the selected menu
$query = "
    SELECT mi.item_name, mi.description, mi.price, mi.availability 
    FROM menu_items mi
    JOIN menu_to_items mt ON mi.item_id = mt.item_id
    WHERE mt.menu_id = ?
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $menu_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Item Details</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/manage_menu.css">
</head>
<body>
<header>
    <?php include 'sidebar_sp.php'; ?>
</header>

<div class="container">
    <h1>Menu Items Details</h1>

    <div id="menu-table-container">
        <table class="menu-table">
            <thead>
                <tr>
                    <th>Item Name</th>
                    <th>Description</th>
                    <th>Price</th>
                    <th>Availability</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?= htmlspecialchars($row['item_name']) ?></td>
                        <td><?= htmlspecialchars($row['description']) ?></td>
                        <td>Rs. <?= number_format($row['price'], 2) ?></td>
                        <td><?= $row['availability'] ? 'YES' : 'NO' ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <div class="nav-buttons">
        <a href="manage_menu_sp.php?user=<?= $userType; ?>" class="action-btn back-btn">BACK</a>
    </div>
</div>

<footer>
    <p>&copy; 2024 Tiffins by Naari. All rights reserved.</p>
</footer>

</body>
</html>
