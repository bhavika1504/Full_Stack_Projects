<?php
session_start();


if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}


if (isset($_POST['add_to_cart'])) {
  
    $item_name = $_POST['item_name'];
    $item_price = $_POST['item_price'];


    $_SESSION['cart'][] = array("name" => $item_name, "price" => $item_price);

   
    echo "<script>alert('Item added to cart!');</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Menu</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/menu.css">
</head>
<body>
    <!-- Header Section -->
    <?php include "header.html" ?>

    <!-- Main Menu Section -->
    <div class="menu-container">
        <h1 class="menu-title">Our Delicious Menu</h1>
        <div class="menu-grid">
            <!-- Dish 1 -->
            <div class="menu-item">
                <img src="images/paneer.jpg" alt="Paneer Butter Masala">
                <h3>Paneer Butter Masala</h3>
                <p>₹150</p>
                <form method="POST">
                    <input type="hidden" name="item_name" value="Paneer Butter Masala">
                    <input type="hidden" name="item_price" value="150">
                    <button type="submit" name="add_to_cart"><i class="fas fa-plus"></i> Add to Order</button>
                </form>
            </div>

            <!-- Dish 2 -->
            <div class="menu-item">
                <img src="images/biryani.jpeg" alt="Veg Biryani">
                <h3>Veg Biryani</h3>
                <p>₹120</p>
                <form method="POST">
                    <input type="hidden" name="item_name" value="Veg Biryani">
                    <input type="hidden" name="item_price" value="120">
                    <button type="submit" name="add_to_cart"><i class="fas fa-plus"></i> Add to Order</button>
                </form>
            </div>

            <!-- Dish 3 -->
            <div class="menu-item">
                <img src="images/alooParatha.jpeg" alt="Aloo Paratha">
                <h3>Aloo Paratha</h3>
                <p>₹50</p>
                <form method="POST">
                    <input type="hidden" name="item_name" value="Aloo Paratha">
                    <input type="hidden" name="item_price" value="50">
                    <button type="submit" name="add_to_cart"><i class="fas fa-plus"></i> Add to Order</button>
                </form>
            </div>

            <!-- Dish 4 -->
            <div class="menu-item">
                <img src="images/chole.jpg" alt="Chole Bhature">
                <h3>Chole Bhature</h3>
                <p>₹120</p>
                <form method="POST">
                    <input type="hidden" name="item_name" value="Chole Bhature">
                    <input type="hidden" name="item_price" value="120">
                    <button type="submit" name="add_to_cart"><i class="fas fa-plus"></i> Add to Order</button>
                </form>
            </div>

            <!-- Dish 5 -->
            <div class="menu-item">
                <img src="images/masala dosa.jpeg" alt="Masala Dosa">
                <h3>Masala Dosa</h3>
                <p>₹80</p>
                <form method="POST">
                    <input type="hidden" name="item_name" value="Masala Dosa">
                    <input type="hidden" name="item_price" value="80">
                    <button type="submit" name="add_to_cart"><i class="fas fa-plus"></i> Add to Order</button>
                </form>
            </div>

            <!-- Dish 6 -->
            <div class="menu-item">
                <img src="images/dalTadka.jpg" alt="Dal Tadka">
                <h3>Dal Tadka</h3>
                <p>₹100</p>
                <form method="POST">
                    <input type="hidden" name="item_name" value="Dal Tadka">
                    <input type="hidden" name="item_price" value="100">
                    <button type="submit" name="add_to_cart"><i class="fas fa-plus"></i> Add to Order</button>
                </form>
            </div>

            <!-- Dish 7 -->
            <div class="menu-item">
                <img src="images/THAALI.png" alt="Thaali">
                <h3>Thaali</h3>
                <p>₹200</p>
                <form method="POST">
                    <input type="hidden" name="item_name" value="Thaali">
                    <input type="hidden" name="item_price" value="200">
                    <button type="submit" name="add_to_cart"><i class="fas fa-plus"></i> Add to Order</button>
                </form>
            </div>

            <!-- Dish 8 -->
            <div class="menu-item">
                <img src="images/idli.png" alt="Idli and Chutney">
                <h3>Idli and Chutney</h3>
                <p>₹60</p>
                <form method="POST">
                    <input type="hidden" name="item_name" value="Idli and Chutney">
                    <input type="hidden" name="item_price" value="60">
                    <button type="submit" name="add_to_cart"><i class="fas fa-plus"></i> Add to Order</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Footer Section -->
    <footer>
        <div class="footer-container">
            <p>&copy; 2024 Tiffins by Naari. All Rights Reserved.</p>
        </div>
    </footer>
</body>
</html>
