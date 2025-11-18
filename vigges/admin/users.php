<div class="user-menu profile-dropdown">
    <span class="username profile-icon">
        <i class="fas fa-user"></i>
        <?php echo htmlspecialchars($_SESSION['username']); ?>
    </span>
    <div class="profile-dropdown-content">
        <div class="profile-header">
            <div class="profile-avatar">
                <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
            </div>
            <div class="profile-info">
                <div class="profile-name"><?php echo htmlspecialchars($_SESSION['username']); ?></div>
                <div class="profile-email"><?php echo htmlspecialchars($_SESSION['email']); ?></div>
            </div>
        </div>
        <ul class="profile-menu">
            <li><a href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
            <li><a href="orders.php"><i class="fas fa-box"></i> My Orders</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>
</div> 