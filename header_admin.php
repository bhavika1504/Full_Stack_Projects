<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navigation Bar</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
       /* General Fix for Overflow */
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

html, body {
    overflow-x: hidden; /* Prevent horizontal scrollbar */
    width: 100%;
}

/* Navigation Bar */
/* Navigation Bar */
nav {
    background-color: #D81B60; /* Vibrant pink */
    position: sticky; /* Fixed position at the top */
    top: 0; 
    left: 0;
    width: 100%;
    z-index: 1000;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.5rem 1rem; /* Consistent padding */
}


/* Logo Styling */
.logo img {
    width: 100px; /* Adjusted size */
    height: auto;
    padding-left: 0; /* Remove extra padding */
}

/* Navigation Links */
.nav-links {
    list-style: none;
    display: flex;
    gap: 2rem; /* Adjust space between links */
    margin: 0;
    padding: 0;
}

.nav-links a {
    text-decoration: none;
    color: white;
    font-size: 22px;
    font-weight: 500;
    transition: color 0.3s ease;
    font-family: 'luminari', serif;
}

.nav-links a:hover {
    color: #640323;
}

/* Icons */
.nav-icons {
    display: flex;
    gap: 1.5rem;
}

.nav-icons .icon {
    font-size: 18px;
    color: white;
    cursor: pointer;
    transition: transform 0.3s ease, color 0.3s ease;
}

.nav-icons .icon:hover {
    transform: scale(1.1);
    color: #640323;
}

    </style>
    
</head>
<body>

<nav>
    <!-- Logo aligned to the left -->
    <a href="index.php" class="logo">
        <img src="images/logo.png" alt="Tiffins by Naari Logo">
    </a>

    <!-- Centered Navigation Links -->
    <ul class="nav-links">
        <li><a href="admin_dashboard.php">Dashboard</a></li>
        <li><a href="manage_menu.php">Manage Menu</a></li>
        <li><a href="manage_orders.php">Manage Orders</a></li>
        <li><a href="manage_subscription.php"> Manage Subscription</a></li>
        <li><a href="manage_feedback.php"> Manage Feedback</a></li>
        <li><a href="manage_customer_support.php"> Manage Customer Support</a></li>
    </ul>

    <!-- Icons aligned to the right -->
    <div class="nav-icons">
       
        <a href="cart.php" class="icon">
            <i class="fa fa-shopping-cart"></i>
        </a>
        <a href="login.php" class="icon">
            <i class="fa fa-user"></i>
        </a>
    </div>
</nav>

</body>
</html>
