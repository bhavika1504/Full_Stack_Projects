<?php
session_start();
include 'db_connection.php';

// Debugging session variable
if (!isset($_SESSION["provider_id"])) {
    die("Provider ID not set. Please log in again.");
}

$providerId = $_SESSION["provider_id"];

// Prepare SQL query to fetch only the logged-in Service Provider’s menus
$query = "
    SELECT 
        m.menu_id,
        m.menu_name, 
        CONCAT(s.first_name, ' ', s.last_name) AS provider_name,
        m.status, 
        COALESCE(SUM(mi.price), 0) AS total_price
    FROM menu_mst m
    JOIN service_provider_reg_mst s ON m.provider_id = s.provider_id
    LEFT JOIN menu_to_items mt ON m.menu_id = mt.menu_id
    LEFT JOIN menu_items mi ON mt.item_id = mi.item_id
    WHERE m.provider_id = ?
    GROUP BY m.menu_id, m.menu_name, s.first_name, s.last_name
";

// Prepare and execute the query
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $providerId);
$stmt->execute();
$result = $stmt->get_result();

// Store menu prices in session
$_SESSION['menu_prices'] = [];
$menuData = [];
while ($row = $result->fetch_assoc()) {
    $_SESSION['menu_prices'][$row['menu_id']] = $row['total_price'];
    $menuData[$row['menu_id']] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Menu</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/manage_menu.css">
</head>
<body>
<header>
    <?php include 'sidebar_sp.php'; ?>
</header>

<div class="container">
    <h1>Manage Menu</h1>
    <a href="add_menu_sp.php" class="add-dish-btn">
        <i class="fas fa-plus"></i>
    </a>
    <div id="menu-table-container">
        <table class="menu-table">
            <thead>
                <tr>
                    <th>Menu Name</th>
                    <th>Provider</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
    <?php if (empty($menuData)) { ?>
        <tr>
            <td colspan="4">No menus found for your account.</td>
        </tr>
    <?php } else { 
        foreach ($menuData as $menu_id => $menu) { ?>
            <tr>
                <td><?= htmlspecialchars($menu['menu_name']) ?></td>
                <td><?= htmlspecialchars($menu['provider_name']) ?></td>
                <td>Rs. <?= number_format($_SESSION['menu_prices'][$menu_id], 2) ?></td>
                <td><?= htmlspecialchars($menu['status']) ?></td>
                <td>
                    <a href="menu_items_sp.php?menu_id=<?= $menu_id ?>" class="action-btn view-btn">View</a>
                    <a href="update_menu_sp.php?menu_id=<?= $menu_id ?>" class="action-btn edit-btn">Edit</a>
                    <?php if ($menu['status'] === 'Active'): ?>
    <button class="action-btn delete-btn" onclick="toggleMenuStatus(<?= $menu_id ?>)">Disable</button>
<?php else: ?>
    <button class="action-btn edit-btn" onclick="toggleMenuStatus(<?= $menu_id ?>)">Activate</button>
<?php endif; ?>

                </td>
            </tr>
        <?php } 
    } ?>
</tbody>

        </table>
    </div>
</div>

<footer>
    <p>Tiffins By Naari</p>
</footer>


<script>
function toggleMenuStatus(menuId) {
    if (confirm('Are you sure you want to change the menu status?')) {
        window.location.href = 'toggle_menu_status_sp.php?menu_id=' + menuId + '&user=sp';
    }
}
</script>



</body>
</html>
