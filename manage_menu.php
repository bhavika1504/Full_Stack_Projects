<?php
session_start();
include 'db_connection.php';

$userType = isset($_GET['user']) ? $_GET['user'] : 'admin';

$query = "
    SELECT 
        m.menu_id,
        m.menu_name, 
        CONCAT(s.first_name, ' ', s.last_name) AS provider_name, 
        m.menu_image,
        COALESCE(SUM(mi.price), 0) AS total_price
    FROM menu_mst m
    JOIN service_provider_reg_mst s ON m.provider_id = s.provider_id
    LEFT JOIN menu_to_items mt ON m.menu_id = mt.menu_id
    LEFT JOIN menu_items mi ON mt.item_id = mi.item_id
    GROUP BY m.menu_id, m.menu_name, s.first_name, s.last_name, m.menu_image
";

$result = $conn->query($query);

// Store menu prices in session
$_SESSION['menu_prices'] = [];
while ($row = $result->fetch_assoc()) {
    $_SESSION['menu_prices'][$row['menu_id']] = $row['total_price'];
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
    <?php include ($userType === 'admin') ? 'sidebar.php' : 'sidebar_sp.php'; ?>
</header>

<div class="container">
    <h1>Manage Menu</h1>
    <a href="add_menu_dets.php?user=<?= $userType; ?>" class="add-dish-btn">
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
    <?php foreach ($_SESSION['menu_prices'] as $menu_id => $total_price) { 
        $query = "SELECT m.menu_name, CONCAT(s.first_name, ' ', s.last_name) AS provider_name , m.status
                  FROM menu_mst m 
                  JOIN service_provider_reg_mst s ON m.provider_id = s.provider_id 
                  WHERE m.menu_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $menu_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        if ($row) { ?>
            <tr>
                <td><?= htmlspecialchars($row['menu_name']) ?></td>
                <td><?= htmlspecialchars($row['provider_name']) ?></td>
                <td>Rs. <?= number_format($total_price, 2) ?></td>
                <td><?=htmlspecialchars($row['status']) ?></td>
                <td>
                    <a href="menu_items.php?menu_id=<?= $menu_id ?>&user=<?= $userType; ?>" class="action-btn view-btn">View</a>
                    <a href="update_menu.php?menu_id=<?= $menu_id ?>&user=<?= $userType; ?>" class="action-btn edit-btn">Edit</a>
                    <?php if ($row['status'] === 'Active'): ?>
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
        window.location.href = 'toggle_menu_status.php?menu_id=' + menuId + '&user=<?= $userType; ?>';
    }
}

</script>

</body>
</html>
