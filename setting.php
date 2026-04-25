<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

include 'header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings | Little&Co.</title>
    <link rel="stylesheet" href="css/setting.css">
</head>
<body>

<main class="settings-page">

    <section class="settings-hero">
        <span class="settings-tag">Account Center</span>
        <h1>Account Settings</h1>
        <p>
            Manage your dashboard, review your orders, check payment history, and control your account in one place.
        </p>
    </section>

    <section class="settings-grid">

        <div class="profile-side">
            <div class="profile-top"></div>

            <div class="profile-body">
                <div class="avatar-circle">
                    <?php if (!empty($_SESSION['avatar'])): ?>
                        <img src="<?php echo $_SESSION['avatar']; ?>?t=<?php echo time(); ?>" alt="Avatar">
                    <?php else: ?>
                        <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
                    <?php endif; ?>
                </div>

                <h2><?php echo htmlspecialchars($_SESSION['username']); ?></h2>
                <p>Welcome to your Little&Co. account settings.</p>
                <span class="mini-badge">My Account</span>
            </div>
        </div>

        <div class="settings-card">
            <h3>Settings Menu</h3>
            <p class="subtext">
                Choose an option below to manage your personal account details and activities.
            </p>

            <div class="settings-options">
                <a href="dashboard.php" class="setting-link">
                    <div class="setting-left">
                        <div class="setting-icon">👤</div>
                        <div class="setting-text">
                            <h4>My Dashboard</h4>
                            <p>View your profile information and account overview.</p>
                        </div>
                    </div>
                    <span class="arrow">›</span>
                </a>

                <a href="order_history.php" class="setting-link">
                    <div class="setting-left">
                        <div class="setting-icon">📦</div>
                        <div class="setting-text">
                            <h4>Order History</h4>
                            <p>Check your previous and current order records.</p>
                        </div>
                    </div>
                    <span class="arrow">›</span>
                </a>

                <a href="payment_history.php" class="setting-link">
                    <div class="setting-left">
                        <div class="setting-icon">💳</div>
                        <div class="setting-text">
                            <h4>Payment History</h4>
                            <p>Review your payment transactions and records.</p>
                        </div>
                    </div>
                    <span class="arrow">›</span>
                </a>

                <a href="logout.php" class="setting-link danger-link">
                    <div class="setting-left">
                        <div class="setting-icon">↩</div>
                        <div class="setting-text">
                            <h4>Logout</h4>
                            <p>Sign out from your account securely.</p>
                        </div>
                    </div>
                    <span class="arrow">›</span>
                </a>
            </div>

            <div class="quick-note">
                Your settings page helps you quickly access important account features without leaving the main shopping experience.
            </div>
        </div>

    </section>

</main>

<?php include 'footer.php'; ?>

</body>
</html>