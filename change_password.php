<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$error = "";
$success = "";

$user_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'");
    $user = mysqli_fetch_assoc($result);

    if (!password_verify($current_password, $user['password'])) {
        $error = "Current password is incorrect.";
    } elseif ($new_password !== $confirm_password) {
        $error = "Passwords do not match.";
    } elseif (strlen($new_password) < 8) {
        $error = "Password must be at least 8 characters.";
    } else {
        $hashed = password_hash($new_password, PASSWORD_DEFAULT);
        mysqli_query($conn, "UPDATE users SET password='$hashed' WHERE id='$user_id'");
        $success = "Password updated successfully!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password | Little&Co.</title>

    <link rel="stylesheet" href="css/change_password.css">
</head>
<body>

<div class="password-shell">
    <div class="password-layout">

        <div class="showcase">
            <span class="brand-pill">Little&Co. • Password Security</span>
            <h1>Update your password beautifully</h1>
            <p class="desc">
                Keep your Little&Co. account safe and secure by updating your password with confidence in a clean and elegant experience.
            </p>

            <div class="feature-pills">
                <span>Secure Account</span>
                <span>Strong Password</span>
                <span>Easy Update</span>
                <span>Safe Access</span>
            </div>

            <div class="mini-cards">
                <div class="mini-card">
                    <h3>Stay Protected</h3>
                    <p>Use a stronger password to better protect your Little&Co. account and personal details.</p>
                </div>

                <div class="mini-card">
                    <h3>Simple & Secure</h3>
                    <p>Update your password in a smooth and secure flow designed to feel simple and modern.</p>
                </div>
            </div>
        </div>

        <div class="password-card">
            <div class="card-inner">

                <div class="logo-line">
                    <a href="home.php">Little<span>&Co.</span></a>
                </div>

                <h1 class="page-title">Change Password</h1>
                <p class="page-subtitle">Update your password securely</p>

                <?php if (!empty($error)): ?>
                    <p class="error-msg"><?php echo htmlspecialchars($error); ?></p>
                <?php endif; ?>

                <?php if (!empty($success)): ?>
                    <p class="success-msg"><?php echo htmlspecialchars($success); ?></p>
                <?php endif; ?>

                <form method="POST" class="password-form">
                    <div class="form-group">
                        <label>Current Password</label>
                        <input type="password" name="current_password" required>
                    </div>

                    <div class="password-panel">
                        <div class="form-group">
                            <label>New Password</label>
                            <input type="password" id="password" name="new_password" required>

                            <div class="password-bar">
                                <div class="password-fill" id="strength-bar"></div>
                            </div>

                            <p id="strength-text" class="strength-text weak">Weak</p>
                            <p class="helper-text">Use at least 8 characters with letters, numbers, and symbols.</p>
                        </div>

                        <div class="form-group">
                            <label>Confirm New Password</label>
                            <input type="password" name="confirm_password" required>
                        </div>
                    </div>

                    <div class="action-row">
                        <button type="submit" class="update-btn">Update Password</button>
                        <a href="dashboard.php" class="back-btn">Back to Dashboard</a>
                    </div>
                </form>

            </div>
        </div>

    </div>
</div>

<script>
const passwordInput = document.getElementById("password");
const strengthBar = document.getElementById("strength-bar");
const strengthText = document.getElementById("strength-text");

if (passwordInput && strengthBar && strengthText) {
    passwordInput.addEventListener("input", function () {
        const value = passwordInput.value;
        let score = 0;

        if (value.length >= 8) score++;
        if (/[a-zA-Z]/.test(value)) score++;
        if (/[0-9]/.test(value)) score++;
        if (/[^A-Za-z0-9]/.test(value)) score++;

        strengthText.className = "strength-text";

        if (value.length === 0) {
            strengthBar.style.width = "0%";
            strengthBar.style.background = "#e53935";
            strengthText.textContent = "Weak";
            strengthText.classList.add("weak");
        } else if (score <= 2) {
            strengthBar.style.width = "30%";
            strengthBar.style.background = "#e53935";
            strengthText.textContent = "Weak";
            strengthText.classList.add("weak");
        } else if (score === 3) {
            strengthBar.style.width = "65%";
            strengthBar.style.background = "#f39c12";
            strengthText.textContent = "Medium";
            strengthText.classList.add("medium");
        } else {
            strengthBar.style.width = "100%";
            strengthBar.style.background = "#00a884";
            strengthText.textContent = "Strong";
            strengthText.classList.add("strong");
        }
    });
}
</script>

</body>
</html>