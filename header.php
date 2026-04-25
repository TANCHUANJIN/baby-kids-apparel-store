<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<link rel="stylesheet" href="css/header.css">

<header class="header">
    <div class="header-container">

        <div class="logo">
            <a href="home.php">Little<span>&Co.</span></a>
        </div>

        <nav class="nav">
            <a href="home.php">Home</a>
            <a href="home.php?category=Baby%20Clothing">Baby</a>
            <a href="home.php?category=Kids%20Clothing">Kids</a>
            <a href="contact.php">Contact</a>
        </nav>

        <div class="header-right">

            <form class="search-box" action="home.php" method="GET">
                <input
                    type="text"
                    name="search"
                    placeholder="Search products..."
                    value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>"
                >
            </form>

            <a href="cart.php" class="cart">
                <span class="cart-icon">🛒</span>
                <span class="cart-count">
                    <?php echo isset($_SESSION['cart_count']) ? $_SESSION['cart_count'] : 0; ?>
                </span>
            </a>

            <?php if (isset($_SESSION['user_id'])): ?>
                <div class="profile-dropdown">
                    <button class="profile-btn" type="button">
                        <div class="profile-circle">
                            <?php if (!empty($_SESSION['avatar'])): ?>
                                <img
                                    src="<?php echo $_SESSION['avatar']; ?>?t=<?php echo time(); ?>"
                                    alt="Avatar"
                                    class="profile-avatar"
                                    style="width: 100%; height: 100%; object-fit: cover; "
                                >
                            <?php else: ?>
                                <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
                            <?php endif; ?>
                        </div>
                        <span class="hello-text">Hi, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                    </button>

                    <div class="dropdown-menu">
                        <p class="profile-name"><?php echo htmlspecialchars($_SESSION['username']); ?></p>
                        <a href="dashboard.php">Dashboard</a>
                        <a href="setting.php">Settings</a>
                        <a href="logout.php">Logout</a>
                    </div>
                </div>
            <?php else: ?>
                <div class="guest-actions">
                    <a href="login.php" class="header-btn login-btn">Login</a>
                    <a href="register.php" class="header-btn register-btn">Register</a>
                </div>
            <?php endif; ?>

        </div>

    </div>
</header>