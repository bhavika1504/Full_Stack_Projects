<?php
session_start();
include 'db_connection.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$is_subscriber = false;
$discount_percentage = 0;

if (isset($_SESSION['customer_id'])) {
    $customer_id = $_SESSION['customer_id'];

    // Fetch subscription details
    $subscriptionQuery = "SELECT subscription_type_id FROM subscription_mst 
                          WHERE customer_id = $customer_id 
                          AND status = 'active' 
                          AND end_date >= CURDATE() 
                          LIMIT 1;";

    $subscriptionResult = $conn->query($subscriptionQuery);

    if ($subscriptionResult->num_rows > 0) {
        $subscriptionData = $subscriptionResult->fetch_assoc();
        $is_subscriber = true;

        // Assign discount based on subscription type
        switch ($subscriptionData['subscription_type_id']) {
            case 1:
                $discount_percentage = 5;
                break;
            case 2:
                $discount_percentage = 10;
                break;
            case 3:
                $discount_percentage = 15;
                break;
            default:
                $discount_percentage = 0;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['add_to_cart'])) {
    if (!isset($_SESSION['customer_id'])) {
        echo "<script>alert('You must be logged in to add items to your order.'); window.location.href='login.php';</script>";
        exit;
    }

    $menu_id = intval($_POST['menu_id']);
    $menu_name = htmlspecialchars($_POST['menu_name']);
    $menu_price = floatval($_POST['menu_price']);
    $mi_id = intval($_POST['mi_id']);

    if ($mi_id == 0) {
        die("Error: mi_id missing for menu_id = $menu_id");
    }

    if (!isset($_SESSION['cart'][$menu_id])) {
        $_SESSION['cart'][$menu_id] = [
            "menu_id" => $menu_id,
            "menu_name" => $menu_name,
            "menu_price" => $menu_price,
            "mi_id" => $mi_id,
            "quantity" => 1
        ];
    } else {
        $_SESSION['cart'][$menu_id]['quantity'] += 1;
    }

    echo "<script>alert('Menu added to order!');</script>";
}

$menuQuery = "
    SELECT m.menu_id, m.menu_name, m.menu_image, 
           GROUP_CONCAT(mi.item_id) AS mi_ids, 
           COALESCE(SUM(mi.price), 0) AS total_price 
    FROM menu_mst m
    LEFT JOIN menu_to_items mt ON m.menu_id = mt.menu_id
    LEFT JOIN menu_items mi ON mt.item_id = mi.item_id
    GROUP BY m.menu_id, m.menu_name, m.menu_image;
";

$menuResult = $conn->query($menuQuery);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu | Tiffins by Naari</title>
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/menu_new.css">
    <script>
        function showMenuItems(menuId) {
            fetch("fetch_items.php?menu_id=" + menuId)
                .then(response => response.text())
                .then(data => {
                    document.getElementById("menu-items-container").innerHTML = data;
                });
        }
    </script>
    <style>
        body {
            padding-top: 100px;
        }

        .menu-container {
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <header><?php include 'header.php'; ?></header>
    <div class="menu-container">
        <div class="menu-left">
            <h1>Our Menu</h1>
            <?php while ($menu = $menuResult->fetch_assoc()) {
                $mi_ids = explode(',', $menu['mi_ids']);
                $first_mi_id = isset($mi_ids[0]) ? intval($mi_ids[0]) : 0;
                $original_price = $menu['total_price'];
                $final_price = $is_subscriber ? $original_price * (1 - $discount_percentage / 100) : $original_price;
                ?>
                <div class="menu-card">
                    <img src="images/menu_images/<?= htmlspecialchars($menu['menu_image']) ?>"
                        alt="<?= htmlspecialchars($menu['menu_name']) ?>" onerror="this.src='images/paneer.jpg'">
                    <div class="menu-info-content" style="flex-grow: 1; padding: 0 20px;">
                        <h2><?= htmlspecialchars($menu['menu_name']) ?></h2>
                        <p class="price">
                            <?php if ($is_subscriber): ?>
                                <span class="original-price">₹<?= number_format($original_price, 2) ?></span>
                                <span class="discounted-price">₹<?= number_format($final_price, 2) ?></span>
                            <?php else: ?>
                                <span class="discounted-price">₹<?= number_format($original_price, 2) ?></span>
                            <?php endif; ?>
                        </p>
                    </div>

                    <div class="menu-card-actions" style="display: flex; gap: 10px;">
                        <button onclick="showMenuItems(<?= $menu['menu_id'] ?>)"
                            class="view_items btn-naari btn-secondary btn-sm">View Items</button>
                        <form method="POST" action="menu_new.php">
                            <input type="hidden" name="menu_id" value="<?= $menu['menu_id'] ?>">
                            <input type="hidden" name="menu_name" value="<?= htmlspecialchars($menu['menu_name']) ?>">
                            <input type="hidden" name="menu_price" value="<?= $final_price ?>">
                            <input type="hidden" name="mi_id" value="<?= $first_mi_id ?>">
                            <button type="submit" name="add_to_cart" class="add_to_cart btn-naari btn-primary btn-sm">Add to
                                Cart</button>
                        </form>
                    </div>
                </div>
            <?php } ?>
        </div>
        <div class="menu-right" id="menu-items-container">
            <h3>Select a menu to see items</h3>
        </div>
    </div>
    <footer class="text-center p-4 mt-5 bg-white border-top">
        <p>&copy; 2024 Tiffins by Naari. All rights reserved.</p>
    </footer>
</body>

</html>