<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$is_logged_in = isset($_SESSION['customer_id']);
$cart_count = isset($_SESSION['cart_count']) ? $_SESSION['cart_count'] : 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .naari-nav {
            position: sticky;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
            padding: 1rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            background: white;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .naari-nav.scrolled {
            padding: 0.75rem 5%;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
        }

        .logo-container {
            display: flex;
            align-items: center;
            transition: transform 0.3s ease;
        }

        .logo-container:hover {
            transform: scale(1.05);
        }

        .logo-container img {
            height: 50px;
            width: auto;
            filter: drop-shadow(0 4px 6px rgba(0, 0, 0, 0.1));
        }

        .nav-menu {
            display: flex;
            gap: 3rem;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .nav-link {
            text-decoration: none;
            color: var(--text-main);
            font-weight: 700;
            font-size: 0.95rem;
            position: relative;
            transition: all 0.3s ease;
            padding: 0.5rem 0;
            letter-spacing: 0.2px;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 3px;
            background: var(--primary-gradient);
            border-radius: 2px;
            transition: width 0.3s ease;
        }

        .nav-link:hover {
            color: var(--primary-color);
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .nav-link.active::after {
            width: 100%;
        }

        .user-dropdown {
            position: relative;
        }

        .dropdown-menu {
            position: absolute;
            top: calc(100% + 15px);
            right: 0;
            background: var(--white);
            min-width: 200px;
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-xl);
            padding: 0.75rem;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all var(--transition-base);
            z-index: 1001;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .dropdown-menu::before {
            content: '';
            position: absolute;
            top: -6px;
            right: 20px;
            width: 12px;
            height: 12px;
            background: var(--white);
            transform: rotate(45deg);
            border-left: 1px solid rgba(0, 0, 0, 0.05);
            border-top: 1px solid rgba(0, 0, 0, 0.05);
        }

        .user-dropdown:hover .dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            text-decoration: none;
            color: var(--text-main);
            border-radius: var(--radius-sm);
            transition: all var(--transition-fast);
            font-weight: 500;
            font-size: 0.95rem;
        }

        .dropdown-item i {
            width: 20px;
            text-align: center;
        }

        .dropdown-item:hover {
            background: var(--primary-light);
            color: var(--primary-color);
            transform: translateX(4px);
        }

        .mobile-toggle {
            display: none;
            font-size: 1.5rem;
            color: var(--text-main);
            cursor: pointer;
            transition: color var(--transition-base);
        }

        .mobile-toggle:hover {
            color: var(--primary-color);
        }

        @media (max-width: 992px) {
            .nav-menu {
                position: fixed;
                top: 80px;
                left: 0;
                width: 100%;
                background: rgba(255, 255, 255, 0.98);
                backdrop-filter: var(--glass-blur);
                flex-direction: column;
                gap: 0;
                padding: 1rem 0;
                box-shadow: var(--shadow-lg);
                transform: translateY(-100%);
                opacity: 0;
                visibility: hidden;
                transition: all var(--transition-base);
            }

            .nav-menu.active {
                transform: translateY(0);
                opacity: 1;
                visibility: visible;
            }

            .nav-menu li {
                padding: 0 2rem;
            }

            .nav-link {
                display: block;
                padding: 1rem 0;
                border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            }

            .nav-link::after {
                display: none;
            }

            .mobile-toggle {
                display: block;
            }
        }

        @media (max-width: 600px) {
            .naari-nav {
                padding: 1rem 4%;
            }

            .logo-container img {
                height: 45px;
            }
        }
    </style>
</head>

<body>

    <nav class="naari-nav" id="mainNav">
        <a href="index.php" class="logo-container">
            <img src="images/logo.png" alt="Naari Logo">
        </a>

        <ul class="nav-menu">
            <li><a href="index.php" class="nav-link">Home</a></li>
            <li><a href="menu_new.php" class="nav-link">Menu</a></li>
            <li><a href="order_new.php" class="nav-link">Orders</a></li>
            <li><a href="subscription_new.php" class="nav-link">Subscriptions</a></li>
            <li><a href="feedback.php" class="nav-link">Feedback</a></li>
        </ul>

        <div class="nav-actions">
            <a href="cart_new.php" class="action-icon">
                <i class="fa fa-shopping-cart"></i>
                <?php if ($cart_count > 0): ?>
                    <span class="cart-dot"><?php echo $cart_count; ?></span>
                <?php endif; ?>
            </a>

            <?php if ($is_logged_in): ?>
                <div class="user-dropdown">
                    <a href="#" class="action-icon">
                        <i class="fa fa-user-circle"></i>
                    </a>
                    <div class="dropdown-menu">
                        <a href="profile.php?customer_id=<?php echo $_SESSION['customer_id']; ?>" class="dropdown-item">
                            <i class="fa fa-user-edit"></i> Profile
                        </a>
                        <a href="change_password.php" class="dropdown-item">
                            <i class="fa fa-lock"></i> Password
                        </a>
                        <div style="border-top: 1px solid #eee; margin: 5px 0;"></div>
                        <a href="logout.php" class="dropdown-item" style="color: #e74c3c;">
                            <i class="fa fa-sign-out-alt"></i> Logout
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <a href="login.php" class="btn-naari btn-primary" style="padding: 8px 20px; font-size: 0.9rem;">
                    Login
                </a>
            <?php endif; ?>
        </div>
    </nav>

    <script>
        // Scroll effect for navigation
        window.addEventListener('scroll', function () {
            const nav = document.getElementById('mainNav');
            if (window.scrollY > 30) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
        });

        // Mobile menu toggle
        function toggleMobileMenu() {
            const navMenu = document.querySelector('.nav-menu');
            const toggleIcon = document.querySelector('.mobile-toggle i');
            navMenu.classList.toggle('active');

            if (navMenu.classList.contains('active')) {
                toggleIcon.classList.remove('fa-bars');
                toggleIcon.classList.add('fa-times');
            } else {
                toggleIcon.classList.remove('fa-times');
                toggleIcon.classList.add('fa-bars');
            }
        }

        // Close mobile menu when clicking outside
        document.addEventListener('click', function (event) {
            const navMenu = document.querySelector('.nav-menu');
            const mobileToggle = document.querySelector('.mobile-toggle');

            if (!navMenu.contains(event.target) && !mobileToggle.contains(event.target)) {
                navMenu.classList.remove('active');
                const toggleIcon = document.querySelector('.mobile-toggle i');
                if (toggleIcon) {
                    toggleIcon.classList.remove('fa-times');
                    toggleIcon.classList.add('fa-bars');
                }
            }
        });
    </script>

</body>

</html>