<?php
session_start();
include 'config.php';

if (!isset($_SESSION['reset_email']) || !isset($_SESSION['otp_verified'])) {
    header("Location: forgot_password.php");
    exit();
}

$error = "";
$email = $_SESSION['reset_email'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if ($new_password !== $confirm_password) {
        $error = "Passwords do not match.";
    } elseif (strlen($new_password) < 8) {
        $error = "Password must be at least 8 characters.";
    } else {
        $hashed = password_hash($new_password, PASSWORD_DEFAULT);

        mysqli_query($conn, "UPDATE users 
                             SET password='$hashed', otp_code=NULL, otp_expiry=NULL 
                             WHERE email='$email'");

        unset($_SESSION['reset_email']);
        unset($_SESSION['otp_verified']);

        echo "<script>alert('Password reset successful!'); window.location='login.php';</script>";
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password | Little&Co.</title>

    <link rel="stylesheet" href="css/reset_password.css">
</head>
<body>

<div class="reset-shell">
    <div class="reset-layout">

        <div class="showcase">
            <span class="brand-pill">Little&Co. • Reset Password</span>
            <h1>Create your new password beautifully</h1>
            <p class="desc">
                Set a new secure password for your Little&Co. account and continue your shopping journey with confidence.
            </p>

            <div class="feature-pills">
                <span>Secure Reset</span>
                <span>Strong Password</span>
                <span>Account Recovery</span>
                <span>Safe Access</span>
            </div>

            <div class="mini-cards">
                <div class="mini-card">
                    <h3>Stay Protected</h3>
                    <p>Use a stronger password to better protect your account and personal information.</p>
                </div>

                <div class="mini-card">
                    <h3>Quick Recovery</h3>
                    <p>Reset your password smoothly and get back into your Little&Co. account faster.</p>
                </div>
            </div>
        </div>

        <div class="reset-card">
            <div class="card-inner">

                <div class="logo-line">
                    <a href="home.php">Little<span>&Co.</span></a>
                </div>

                <h1 class="page-title">Reset Password</h1>
                <p class="page-subtitle">Set your new password</p>

                <?php if (!empty($error)): ?>
                    <p class="error-msg"><?php echo htmlspecialchars($error); ?></p>
                <?php endif; ?>

                <form method="POST" class="reset-form">
                    <div class="password-panel">
                        <div class="form-group">
                            <label>New Password</label>
                            <input type="password" id="new_password" name="new_password" required>

                            <div class="password-bar">
                                <div class="password-fill" id="strength-bar"></div>
                            </div>

                            <p id="strength-text" class="strength-text weak">Weak</p>
                            <p class="helper-text">Use at least 8 characters with letters, numbers, and symbols.</p>
                        </div>

                        <div class="form-group">
                            <label>Confirm Password</label>
                            <input type="password" id="confirm_password" name="confirm_password" required>
                            <p id="match-text" class="match-text">Passwords match.</p>
                            <p id="mismatch-text" class="mismatch-text">Passwords do not match.</p>
                        </div>
                    </div>

                    <button type="submit" class="reset-btn">Reset Password</button>
                </form>

                <div class="bottom-links">
                    Back to <a href="login.php">Login</a>
                </div>

            </div>
        </div>

    </div>
</div>

<script>
const passwordInput = document.getElementById("new_password");
const confirmInput = document.getElementById("confirm_password");
const strengthBar = document.getElementById("strength-bar");
const strengthText = document.getElementById("strength-text");
const matchText = document.getElementById("match-text");
const mismatchText = document.getElementById("mismatch-text");

function updateStrength() {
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
}

function checkMatch() {
    const password = passwordInput.value;
    const confirm = confirmInput.value;

    if (confirm.length === 0) {
        matchText.style.display = "none";
        mismatchText.style.display = "none";
        return;
    }

    if (password === confirm) {
        matchText.style.display = "block";
        mismatchText.style.display = "none";
    } else {
        matchText.style.display = "none";
        mismatchText.style.display = "block";
    }
}

passwordInput.addEventListener("input", function () {
    updateStrength();
    checkMatch();
});

confirmInput.addEventListener("input", checkMatch);
</script>

</body>
</html>