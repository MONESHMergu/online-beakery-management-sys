<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<header class="header">
    <div class="header-container">
        <div class="logo">
            <a href="home.php">
                <i class="fas fa-birthday-cake"></i>
                <span class="brand-name">SweetWhisk</span>
            </a>
        </div>
        
        <nav class="nav-menu">
            <ul>
                <li><a href="home.php"><i class="fas fa-home"></i>Home</a></li>
                <li><a href="Products1.php"><i class="fas fa-store"></i>Products</a></li>
                <li><a href="about.php"><i class="fas fa-info-circle"></i>About</a></li>
                <li><a href="contact.php"><i class="fas fa-envelope"></i>Contact</a></li>
                <li><a href="cart1.php"><i class="fas fa-shopping-cart"></i>Cart</a></li>
            </ul>
        </nav>

        <div class="auth-buttons">
            <?php if (isset($_SESSION['user_id'])): ?>
                <div class="user-menu">
                    <span class="username">
                        <i class="fas fa-user"></i>
                        <?php 
                        if (isset($_SESSION['username'])) {
                            echo htmlspecialchars($_SESSION['username']);
                        } else {
                            echo 'User';
                        }
                        ?>
                    </span>
                    <a href="logout.php" class="logout-btn">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            <?php else: ?>
                <a href="login.php" class="login-btn">
                    <i class="fas fa-sign-in-alt"></i> Login
                </a>
                <a href="signup.php" class="signup-btn">
                    <i class="fas fa-user-plus"></i> Sign Up
                </a>
            <?php endif; ?>
        </div>
    </div>
</header>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Lobster&display=swap');
    /* Reset and base styles */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    
    body {
        font-family: 'Poppins', sans-serif;
        line-height: 1.6;
        color: #333;
    }
    
    /* Header styles */
    .header {
        background: linear-gradient(90deg, #b39ddb 60%, #81d4fa 100%);
        box-shadow: 0 4px 24px rgba(179, 157, 219, 0.13);
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 1000;
        padding: 1.1rem 0;
        transition: all 0.3s cubic-bezier(.4,0,.2,1);
    }
    
    .header:hover {
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
    }

    .header-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 2rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    /* Logo styles */
    .logo a {
        display: flex;
        align-items: center;
        text-decoration: none;
        color: #6a1b9a;
        font-size: 2rem;
        font-weight: 700;
        font-family: 'Lobster', cursive;
        letter-spacing: 1px;
        transition: all 0.3s cubic-bezier(.4,0,.2,1);
    }
    
    .logo a:hover {
        transform: scale(1.07);
    }

    .logo i {
        margin-right: 0.7rem;
        font-size: 2.2rem;
        color: #ffd54f;
        text-shadow: 0 2px 8px #fff8f0;
    }

    .brand-name {
        font-family: 'Lobster', cursive;
        color: #6a1b9a;
        font-size: 2rem;
        letter-spacing: 1px;
    }

    /* Navigation menu styles */
    .nav-menu ul {
        display: flex;
        gap: 2.5rem;
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .nav-menu a {
        text-decoration: none;
        color: #3e2c5c;
        font-weight: 400;
        font-size: 1.1rem;
        transition: color 0.2s;
        position: relative;
        padding: 0.5rem 0;
        font-family: 'Nunito', sans-serif;
    }
    
    .nav-menu a::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 0;
        height: 2.5px;
        background: #ffd54f;
        transition: width 0.3s cubic-bezier(.4,0,.2,1);
        border-radius: 2px;
    }
    
    .nav-menu a:hover {
        color: #6a1b9a;
    }
    
    .nav-menu a:hover::after {
        width: 100%;
    }

    .nav-menu i {
        margin-right: 0.5rem;
        color: #ffd54f;
    }

    /* Auth buttons styles */
    .auth-buttons {
        display: flex;
        gap: 1rem;
        align-items: center;
    }

    .login-btn, .signup-btn {
        padding: 0.6rem 1.3rem;
        border-radius: 25px;
        text-decoration: none;
        font-weight: 600;
        font-family: 'Nunito', sans-serif;
        font-size: 1.05rem;
        transition: all 0.2s cubic-bezier(.4,0,.2,1);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .login-btn {
        color: #6a1b9a;
        border: 2px solid #b39ddb;
        background: #fff;
    }

    .signup-btn {
        background: linear-gradient(90deg, #b39ddb, #ffd54f);
        color: #3e2c5c;
        border: none;
    }

    .login-btn:hover {
        background: #b39ddb;
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px #b39ddb55;
    }

    .signup-btn:hover {
        background: linear-gradient(90deg, #ffd54f, #b39ddb);
        color: #3e2c5c;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px #ffd54f55;
    }

    /* User menu styles */
    .user-menu {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .username {
        font-family: 'Nunito', sans-serif;
        color: #6a1b9a;
        font-weight: 400;
        font-size: 1.05rem;
        display: flex;
        align-items: center;
        gap: 0.4rem;
    }
    
    .username i {
        color: #e91e63;
    }

    .logout-btn {
        color: #fff;
        background: #d1c4e9;
        border-radius: 20px;
        padding: 0.5rem 1.1rem;
        text-decoration: none;
        font-weight: 600;
        font-family: 'Nunito', sans-serif;
        transition: background 0.2s;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .logout-btn:hover {
        background: #c2185b;
        color: #fff;
    }
    
    /* Responsive styles */
    @media (max-width: 900px) {
        .header-container {
            padding: 0 1rem;
        }
        
        .nav-menu ul {
            gap: 1.2rem;
        }
    }

    @media (max-width: 700px) {
        .header-container {
            flex-direction: column;
            gap: 0.7rem;
            align-items: flex-start;
        }
        
        .nav-menu ul {
            flex-direction: column;
            gap: 0.7rem;
        }
    }

    /* Profile Dropdown Styles */
    .profile-dropdown {
        position: relative;
        cursor: pointer;
    }

    .profile-dropdown-content {
        position: absolute;
        top: 100%;
        right: 0;
        background: white;
        min-width: 250px;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        padding: 15px;
        opacity: 0;
        visibility: hidden;
        transform: translateY(10px);
        transition: all 0.3s ease;
        z-index: 1000;
    }

    .profile-dropdown:hover .profile-dropdown-content {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    .profile-header {
        display: flex;
        align-items: center;
        gap: 12px;
        padding-bottom: 12px;
        border-bottom: 1px solid #eee;
        margin-bottom: 12px;
    }

    .profile-avatar {
        width: 45px;
        height: 45px;
        background: var(--primary-color);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.2rem;
        font-weight: 600;
    }

    .profile-info {
        flex: 1;
    }

    .profile-name {
        font-size: 1rem;
        font-weight: 600;
        color: var(--text-color);
        margin-bottom: 2px;
    }

    .profile-email {
        font-size: 0.85rem;
        color: #666;
    }

    .profile-menu {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .profile-menu li {
        margin-bottom: 8px;
    }

    .profile-menu li:last-child {
        margin-bottom: 0;
    }

    .profile-menu a {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 12px;
        color: var(--text-color);
        text-decoration: none;
        border-radius: 6px;
        transition: all 0.2s ease;
    }

    .profile-menu a:hover {
        background: #f8f9fa;
        color: var(--primary-color);
    }

    .profile-menu i {
        font-size: 1rem;
        width: 20px;
        text-align: center;
    }

    /* Update existing profile icon styles */
    .profile-icon {
        font-size: 1.5rem;
        color: var(--text-color);
        transition: color 0.3s ease;
    }

    .profile-dropdown:hover .profile-icon {
        color: var(--primary-color);
    }

    @media (max-width: 768px) {
        .profile-dropdown-content {
            position: fixed;
            top: 70px;
            right: 15px;
            left: 15px;
            min-width: auto;
        }
    }
</style>