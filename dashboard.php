<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$result = mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($result);

if (!$user) {
    session_destroy();
    header("Location: login.php");
    exit();
}

$username = $user['username'];
$email = $user['email'] ?? 'No email';
$role = $user['role'] ?? 'Customer';
?>

<link rel="stylesheet" href="css/dashboard.css">
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/dashboard.css">
</head>

<body>

<div class="dashboard-container">

    <!-- TOP BAR -->
    <div class="topbar">
        <div class="logo">
            <a href="home.php">Little<span>&Co.</span></a>
        </div>

        <div class="top-actions">
            <a href="home.php" class="link">Back to Shop</a>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </div>

    <!-- HERO -->
    <div class="hero">
        <h1>Welcome back, <?php echo $username; ?> 👋</h1>
        <p>Manage your account and profile settings</p>
    </div>

    <!-- PROFILE CARD -->
    <div class="profile-card">

        <div class="avatar">
            <?php if (!empty($_SESSION['avatar'])): ?>
                <img src="<?php echo $_SESSION['avatar']; ?>?t=<?php echo time(); ?>">
            <?php else: ?>
                <?php echo strtoupper(substr($username,0,1)); ?>
            <?php endif; ?>
        </div>

        <h2><?php echo $username; ?></h2>
        <p><?php echo $email; ?></p>

        <span class="role"><?php echo ucfirst($role); ?></span>

    </div>

    <!-- INFO BOX -->
    <div class="info-grid">

        <div class="box">
            <h3>Status</h3>
            <p>Active</p>
        </div>

        <div class="box">
            <h3>Security</h3>
            <p>Password Protected</p>
        </div>

        <div class="box">
            <h3>Email</h3>
            <p>Verified</p>
        </div>

        <div class="box">
            <h3>User ID</h3>
            <p>#<?php echo $user['id']; ?></p>
        </div>

    </div>

    <!-- ACTION BUTTONS -->
    <div class="actions">

        <a href="edit_profile.php" class="btn primary">Edit Profile</a>
        <a href="change_password.php" class="btn soft">Change Password</a>
        <a href="setting.php" class="btn light">Settings</a>

    </div>

</div>

</body>
</html>