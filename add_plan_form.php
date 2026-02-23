<?php
include 'db_connection.php'; // Database connection
include 'sidebar.php'; // Sidebar

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $subscription_type = mysqli_real_escape_string($conn, $_POST['plan_name']); // Plan Name
    $price = mysqli_real_escape_string($conn, $_POST['price']); // Plan Price
    $description = mysqli_real_escape_string($conn, $_POST['description']); // Plan Description
    $created_at = date("Y-m-d H:i:s"); // Current Timestamp

    // Insert data into `subscription_type_tbl`
    $query = "INSERT INTO subscription_type_tbl (subscription_type, price, description, created_at) 
              VALUES ('$subscription_type', '$price', '$description', '$created_at')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Plan added successfully!'); window.location.href='manage_subscription.php';</script>";
    } else {
        echo "<script>alert('Error adding plan: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Plan</title>
    <link rel="stylesheet" href="css/add_menu.css">
</head>
<body>

    <div class="container">
        <h1 id="title1">ADD PLAN</h1>
        <form class="add-dish-form" action="" method="POST">
            <div class="menu-details">
                <div class="form-group">
                    <label for="plan-name">PLAN NAME:</label>
                    <input type="text" id="plan-name" name="plan_name" placeholder="Enter plan name" required>
                </div>

                <div class="form-group">
                    <label for="price">PRICE:</label>
                    <input type="text" id="price" name="price" required>
                </div>

                <div class="form-group">
                    <label for="description">DESCRIPTION:</label>
                    <input type="text" id="description" name="description" required>
                </div>
            </div>

            <button type="submit" class="action-btn">Add Plan</button>
        </form>

        <div class="view-menu">
            <a href="manage_subscription.php">BACK</a>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 Tiffins by Naari. All rights reserved.</p>
    </footer>

</body>
</html>
