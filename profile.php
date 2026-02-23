<?php
session_start();
include 'db_connection.php';

if (isset($_GET['customer_id']) && is_numeric($_GET['customer_id'])) {
    $customer_id = $_GET['customer_id'];
} elseif (isset($_SESSION['customer_id'])) {
    $customer_id = $_SESSION['customer_id'];
} else {
    die("Customer ID not provided.");
}

// Fetch user details
$sql = "SELECT c.first_name, c.last_name, c.email, c.phone, 
        a.street, ci.city_name, s.state_name, co.country_name, a.postal_code 
        FROM customer_reg_mst c
        JOIN address_table a ON c.address_id = a.address_id
        JOIN city_table ci ON a.city_id = ci.city_id
        JOIN state_table s ON ci.state_id = s.state_id
        JOIN country_table co ON s.country_id = co.country_id
        WHERE c.customer_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
} else {
    die("User not found.");
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Page</title>
    <style>
       body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(to right, #ff9a9e, #fad0c4);
    display: flex;
    flex-direction: column;
    align-items: center; /* Centers only horizontally */
    margin: 0;
    padding-top: 80px; /* Adjust for header height */
}

header {
    width: 100%;
    padding: 20px 0;
    text-align: center;
    color: white;
    font-size: 20px;
    font-weight: bold;
    position: fixed;
    top: 0;
    left: 0;
    margin-top: -20px;
}

.profile-container {
    display: flex;
    width: 60%;
    background: white;
    border-radius: 12px;
    box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
    overflow: hidden;
    margin-top: 100px;
}

        /* Left Side - Profile Section */
        .profile-left {
            width: 35%;
            background: linear-gradient(to bottom right,rgb(201, 37, 86), #feb47b);
            color: white;
            
            text-align: center;
            padding: 40px 20px;
        }

        .profile-pic {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid white;
            margin-bottom: 15px;
        }

        .profile-name {
            font-size: 50px;
            font-weight: bold;
            margin-top: 50px;
        }

        /* Right Side - Information Section */
        .profile-right {
            width: 65%;
            padding: 40px;
            color: #333;
        }

        .profile-right h3 {
            font-size: 18px;
            margin-bottom: 10px;
            border-bottom: 2px solid #ff7e5f;
            display: inline-block;
            padding-bottom: 5px;
        }

        .info-group {
            display: flex;
            justify-content: space-between;
            margin: 10px 0;
            font-size: 16px;
        }

        .info-group strong {
            color: #555;
        }
        .back-btn {
    background-color: #ff4d6d; /* A vibrant pinkish-red */
    color: white;
    font-weight: bold;
    padding: 10px 20px;
    border: none;
    border-radius: 8px;
    transition: 0.3s ease-in-out;
    box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.2);
}

.back-btn:hover {
    background-color: #e63950; /* Slightly darker on hover */
    transform: scale(1.05);
}
        footer {
    text-align: center;
    background-color: #D81B60;
    color: #fff;
    padding: 10px 0;
    position: fixed;
    bottom: 0;
    width: 100%;
}

footer p {
    margin: 0;
    font-size: 14px;
}
    </style>
</head>
<body>
    <header >
    <?php include 'header.php';?>
    </header>

<div class="profile-container">
    <!-- Left Section - Profile Picture & Name -->
    <div class="profile-left">
        
        <p class="profile-name"><?php echo htmlspecialchars($user['first_name'] . " " . $user['last_name']); ?></p>
        <p>Customer</p>
    </div>

    <!-- Right Section - Contact & Address -->
    <div class="profile-right">
        <h3>Contact Information</h3>
        <div class="info-group">
            <strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?>
        </div>
        <div class="info-group">
            <strong>Phone:</strong> <?php echo htmlspecialchars($user['phone']); ?>
        </div>

        <h3>Address</h3>
        <div class="info-group">
            <strong>Street:</strong> <?php echo htmlspecialchars($user['street']); ?>
        </div>
        <div class="info-group">
            <strong>City:</strong> <?php echo htmlspecialchars($user['city_name']); ?>
        </div>
        <div class="info-group">
            <strong>State:</strong> <?php echo htmlspecialchars($user['state_name']); ?>
        </div>
        <div class="info-group">
            <strong>Country:</strong> <?php echo htmlspecialchars($user['country_name']); ?>
        </div>
        <div class="info-group">
            <strong>Pincode:</strong> <?php echo htmlspecialchars($user['postal_code']); ?>
        </div>
        <button type="button" class="back-btn" onclick="window.location.href='index.php'">BACK</button>
    </div>
    
</div>
<footer>
        <p>&copy; 2024 Tiffins by Naari. All rights reserved.</p>
    </footer>
</body>
</html>
