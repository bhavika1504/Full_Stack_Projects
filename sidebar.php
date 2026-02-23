<aside class="naari-sidebar">
    <div class="sidebar-header">
        <div class="logo-container">
            <img src="images/logo.png" alt="Naari Logo" class="logo-img">
            <span class="logo-text">Naari <span class="text-gradient">Admin</span></span>
        </div>
    </div>

    <nav class="sidebar-menu">
        <div class="menu-label">Analytics & Overview</div>
        <a href="admin.php"
            class="menu-link <?php echo basename($_SERVER['PHP_SELF']) == 'admin.php' ? 'active' : ''; ?>">
            <div class="menu-icon"><i class="fas fa-th-large"></i></div>
            <span>Dashboard</span>
        </a>
        <a href="reports.php"
            class="menu-link <?php echo basename($_SERVER['PHP_SELF']) == 'reports.php' ? 'active' : ''; ?>">
            <div class="menu-icon"><i class="fas fa-chart-line"></i></div>
            <span>Analytics</span>
        </a>

        <div class="menu-label mt-4">Management</div>
        <a href="manage_menu.php?user=admin"
            class="menu-link <?php echo basename($_SERVER['PHP_SELF']) == 'manage_menu.php' ? 'active' : ''; ?>">
            <div class="menu-icon"><i class="fas fa-utensils"></i></div>
            <span>Menu Management</span>
        </a>
        <a href="manage_orders.php"
            class="menu-link <?php echo basename($_SERVER['PHP_SELF']) == 'manage_orders.php' ? 'active' : ''; ?>">
            <div class="menu-icon"><i class="fas fa-shopping-bag"></i></div>
            <span>Active Orders</span>
        </a>
        <a href="manage_payment.php"
            class="menu-link <?php echo basename($_SERVER['PHP_SELF']) == 'manage_payment.php' ? 'active' : ''; ?>">
            <div class="menu-icon"><i class="fas fa-wallet"></i></div>
            <span>Transactions</span>
        </a>
        <a href="manage_subscription.php"
            class="menu-link <?php echo basename($_SERVER['PHP_SELF']) == 'manage_subscription.php' ? 'active' : ''; ?>">
            <div class="menu-icon"><i class="fas fa-calendar-check"></i></div>
            <span>Subscriptions</span>
        </a>

        <div class="menu-label mt-4">Support & Feedback</div>
        <a href="manage_feedback.php"
            class="menu-link <?php echo basename($_SERVER['PHP_SELF']) == 'manage_feedback.php' ? 'active' : ''; ?>">
            <div class="menu-icon"><i class="fas fa-star"></i></div>
            <span>Reviews</span>
        </a>
        <a href="manage_customer_support.php"
            class="menu-link <?php echo basename($_SERVER['PHP_SELF']) == 'manage_customer_support.php' ? 'active' : ''; ?>">
            <div class="menu-icon"><i class="fas fa-headset"></i></div>
            <span>Support</span>
        </a>
    </nav>

    <div class="sidebar-footer">
        <a href="index.php" class="menu-link logout-link">
            <div class="menu-icon"><i class="fas fa-external-link-alt"></i></div>
            <span>Exit to Site</span>
        </a>
    </div>
</aside>

<style>
    .naari-sidebar {
        width: 280px;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        color: var(--text-main);
        position: fixed;
        top: 0;
        left: 0;
        height: 100vh;
        padding: 2.5rem 1.5rem;
        box-shadow: 10px 0 40px rgba(0, 0, 0, 0.03);
        z-index: 1000;
        display: flex;
        flex-direction: column;
        border-right: 1px solid rgba(0, 0, 0, 0.05);
        transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .sidebar-header {
        margin-bottom: 3rem;
    }

    .logo-container {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .logo-img {
        height: 48px;
        width: auto;
    }

    .logo-text {
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--secondary-color);
        letter-spacing: -1px;
    }

    .menu-label {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        color: var(--text-light);
        letter-spacing: 1px;
        margin-bottom: 1rem;
        padding-left: 1rem;
    }

    .sidebar-menu {
        display: flex;
        flex-direction: column;
        gap: 8px;
        flex-grow: 1;
        overflow-y: auto;
        padding-right: 5px;
    }

    .sidebar-menu::-webkit-scrollbar {
        width: 4px;
    }

    .sidebar-menu::-webkit-scrollbar-thumb {
        background: rgba(0, 0, 0, 0.05);
        border-radius: 10px;
    }

    .menu-link {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 12px 16px;
        text-decoration: none;
        color: var(--text-muted);
        font-weight: 600;
        border-radius: 16px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        font-size: 0.95rem;
    }

    .menu-icon {
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(0, 0, 0, 0.02);
        border-radius: 10px;
        transition: inherit;
    }

    .menu-link i {
        font-size: 1.1rem;
    }

    .menu-link:hover {
        background: rgba(0, 0, 0, 0.03);
        color: var(--primary-color);
        transform: translateX(5px);
    }

    .menu-link.active {
        background: var(--primary-gradient);
        color: white;
        box-shadow: 0 10px 20px rgba(233, 30, 99, 0.15);
    }

    .menu-link.active .menu-icon {
        background: rgba(255, 255, 255, 0.2);
    }

    .sidebar-footer {
        padding-top: 2rem;
        border-top: 1px solid rgba(0, 0, 0, 0.05);
    }

    .logout-link {
        color: #d63031;
    }

    .logout-link:hover {
        background: #fff5f5;
        color: #d63031;
    }

    @media (max-width: 992px) {
        .naari-sidebar {
            transform: translateX(-100%);
        }

        .naari-sidebar.active {
            transform: translateX(0);
        }
    }
</style>