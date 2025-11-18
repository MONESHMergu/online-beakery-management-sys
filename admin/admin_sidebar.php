<style>
    .sidebar {
        width: var(--sidebar-width);
        background: #fff;
        height: 100vh;
        position: fixed;
        left: 0;
        top: 0;
        box-shadow: 4px 0 24px var(--shadow-color);
        display: flex;
        flex-direction: column;
        z-index: 100;
    }

    .sidebar-header {
        padding: 1.5rem;
        text-align: center;
        border-bottom: 1px solid var(--border-color);
    }

    .sidebar-header .logo {
        font-size: 2rem;
        font-weight: 700;
        color: var(--primary-color);
    }

    .nav-menu {
        flex: 1;
        padding-top: 1rem;
    }

    .nav-item {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem 1.5rem;
        color: var(--text-light);
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
    }
    
    .nav-item:hover, .nav-item.active {
        background-color: var(--background-color);
        color: var(--primary-color);
        border-right: 4px solid var(--primary-color);
    }
    
    .nav-item i {
        font-size: 1.25rem;
    }
</style>

<div class="sidebar">
    <div class="sidebar-header">
        <h2 class="logo">SweetWhisk</h2>
    </div>
    <ul class="nav-menu">
        <li><a href="admin_dashboard.php" class="nav-item active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
        <li><a href="orders.php" class="nav-item"><i class="fas fa-shopping-cart"></i> Orders</a></li>
        <li><a href="products.php" class="nav-item"><i class="fas fa-box"></i> Products</a></li>
        <li><a href="customers.php" class="nav-item"><i class="fas fa-users"></i> Customers</a></li>
        <li><a href="contact_messages.php" class="nav-item"><i class="fas fa-envelope"></i> Messages</a></li>
        <li><a href="admin_settings.php" class="nav-item"><i class="fas fa-cog"></i> Settings</a></li>
        <li><a href="admin_logout.php" class="nav-item"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</div> 