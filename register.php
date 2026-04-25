<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['full_name'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $state = $_POST['state'];
    $postcode = $_POST['postcode'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        echo "<script>alert('Passwords do not match');</script>";
    } else {

        $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

        if (mysqli_num_rows($check) > 0) {
            echo "<script>alert('Email already exists');</script>";
        } else {

            $check_phone = mysqli_query($conn, "SELECT * FROM users WHERE phone='$phone'");
            if (mysqli_num_rows($check_phone) > 0) {
                echo "<script>alert('Phone number already exists');</script>";
            } else {

                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                $sql = "INSERT INTO users (full_name, username, email, phone, address, state, postcode, password)
                        VALUES ('$name', '$username', '$email', '$phone', '$address', '$state', '$postcode', '$hashed_password')";

                if (mysqli_query($conn, $sql)) {
                    echo "<script>alert('Register success!'); window.location.href='login.php';</script>";
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Little&Co.</title>

    <link rel="stylesheet" href="css/register.css">
</head>
<body>

<div class="register-shell">
    <div class="register-layout">

        <div class="showcase">
            <span class="brand-pill">Little&Co. • Create Your Account</span>
            <h1>Join beautifully, shop confidently</h1>
            <p class="desc">
                Create your Little&Co. account to enjoy a smoother shopping experience for baby and kids essentials, manage your details, and keep everything in one lovely place.
            </p>

            <div class="feature-row">
                <span>Secure Account</span>
                <span>Easy Access</span>
                <span>Lovely Shopping</span>
                <span>Fast Checkout</span>
            </div>

            <div class="mini-cards">
                <div class="mini-card">
                    <h3>Personal Profile</h3>
                    <p>Save your personal information and manage your account in one simple dashboard.</p>
                </div>
                <div class="mini-card">
                    <h3>Shopping Ready</h3>
                    <p>Create your account once and enjoy a smoother shopping journey anytime.</p>
                </div>
            </div>
        </div>

        <div class="register-card">
            <div class="card-inner">

                <div class="logo-line">
                    <a href="home.php">Little<span>&Co.</span></a>
                </div>

                <h1 class="register-title">Create Account</h1>
                <p class="register-subtitle">Join Little&Co. and start your beautiful shopping experience</p>

                <form class="register-form" id="registerForm" action="" method="POST">

                    <div class="form-row">
                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" name="full_name" required>
                        </div>

                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" id="username" name="username" placeholder="kelvin_123" required>
                            <div class="helper-text">3-30 characters • Letters, numbers, underscores only</div>
                            <div class="error-text" id="username-error">Username must be 3-30 characters and only contain letters, numbers, and underscores.</div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" id="email" name="email" placeholder="you@example.com" required>
                            <div class="error-text" id="email-error">Please enter a valid email address.</div>
                        </div>

                        <div class="form-group">
                            <label>Phone Number</label>
                            <input type="text" name="phone" placeholder="+60123456789" required>
                            <div class="helper-text">Include country code, e.g. +60123456789</div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Address</label>
                        <input type="text" name="address" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>State</label>
                            <select name="state" required>
                                <option value="Johor">Johor</option>
                                <option value="Kedah">Kedah</option>
                                <option value="Kelantan">Kelantan</option>
                                <option value="Melaka">Melaka</option>
                                <option value="Negeri Sembilan">Negeri Sembilan</option>
                                <option value="Pahang">Pahang</option>
                                <option value="Perak">Perak</option>
                                <option value="Perlis">Perlis</option>
                                <option value="Pulau Pinang">Pulau Pinang</option>
                                <option value="Sabah">Sabah</option>
                                <option value="Sarawak">Sarawak</option>
                                <option value="Selangor">Selangor</option>
                                <option value="Terengganu">Terengganu</option>
                                <option value="Kuala Lumpur">Kuala Lumpur</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Postcode</label>
                            <input type="text" name="postcode" required>
                        </div>
                    </div>

                    <div class="password-card">
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" id="password" name="password" placeholder="Create a strong password" required>

                            <div class="password-bar">
                                <div class="password-fill" id="password-fill"></div>
                            </div>

                            <div class="password-strength weak" id="password-strength">WEAK</div>
                            <div class="helper-text">Minimum 8 characters • Mix of letters, numbers & symbols</div>
                            <div class="error-text" id="password-error">Password must be at least 8 characters.</div>
                        </div>

                        <div class="form-group">
                            <label>Confirm Password</label>
                            <input type="password" id="confirm_password" name="confirm_password" placeholder="Re-enter your password" required>
                            <div class="error-text" id="confirm-error">Passwords do not match.</div>
                            <div class="success-text" id="confirm-success">Passwords match.</div>
                        </div>
                    </div>

                    <button type="submit" class="register-btn">Create Account</button>

                    <div class="divider">Little&Co.</div>

                    <div class="signin-text">
                        Already have an account? <a href="login.php">Sign in here</a>
                    </div>

                    <div class="security-box">
                        End-to-end encryption • Secure account registration • Beautiful shopping starts here
                    </div>
                </form>

            </div>
        </div>

    </div>
</div>

<script>
const passwordInput = document.getElementById("password");
const confirmPasswordInput = document.getElementById("confirm_password");
const passwordStrength = document.getElementById("password-strength");
const passwordFill = document.getElementById("password-fill");

const usernameInput = document.getElementById("username");
const emailInput = document.getElementById("email");

const usernameError = document.getElementById("username-error");
const emailError = document.getElementById("email-error");
const passwordError = document.getElementById("password-error");
const confirmError = document.getElementById("confirm-error");
const confirmSuccess = document.getElementById("confirm-success");

passwordInput.addEventListener("input", function () {
    const value = passwordInput.value;
    let score = 0;

    if (value.length >= 8) score++;
    if (/[A-Z]/.test(value) || /[a-z]/.test(value)) score++;
    if (/[0-9]/.test(value)) score++;
    if (/[^A-Za-z0-9]/.test(value)) score++;

    passwordStrength.className = "password-strength";

    if (value.length === 0) {
        passwordStrength.textContent = "WEAK";
        passwordStrength.classList.add("weak");
        passwordFill.style.width = "0%";
        passwordFill.style.background = "#ff4d4f";
        passwordError.style.display = "none";
        return;
    }

    if (score <= 2) {
        passwordStrength.textContent = "WEAK";
        passwordStrength.classList.add("weak");
        passwordFill.style.width = "30%";
        passwordFill.style.background = "#ff4d4f";
    } else if (score === 3) {
        passwordStrength.textContent = "MEDIUM";
        passwordStrength.classList.add("medium");
        passwordFill.style.width = "65%";
        passwordFill.style.background = "#f5a623";
    } else {
        passwordStrength.textContent = "STRONG";
        passwordStrength.classList.add("strong");
        passwordFill.style.width = "100%";
        passwordFill.style.background = "#14c8b0";
    }

    if (value.length < 8) {
        passwordError.style.display = "block";
    } else {
        passwordError.style.display = "none";
    }

    checkPasswordMatch();
});

confirmPasswordInput.addEventListener("input", checkPasswordMatch);

function checkPasswordMatch() {
    const password = passwordInput.value;
    const confirmPassword = confirmPasswordInput.value;

    if (confirmPassword.length === 0) {
        confirmError.style.display = "none";
        confirmSuccess.style.display = "none";
        return;
    }

    if (password === confirmPassword) {
        confirmError.style.display = "none";
        confirmSuccess.style.display = "block";
    } else {
        confirmError.style.display = "block";
        confirmSuccess.style.display = "none";
    }
}

document.getElementById("registerForm").addEventListener("submit", function (e) {
    let isValid = true;

    const usernameValue = usernameInput.value.trim();
    const emailValue = emailInput.value.trim();
    const passwordValue = passwordInput.value;
    const confirmPasswordValue = confirmPasswordInput.value;

    const usernamePattern = /^[A-Za-z0-9_]{3,30}$/;
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!usernamePattern.test(usernameValue)) {
        usernameError.style.display = "block";
        isValid = false;
    } else {
        usernameError.style.display = "none";
    }

    if (!emailPattern.test(emailValue)) {
        emailError.style.display = "block";
        isValid = false;
    } else {
        emailError.style.display = "none";
    }

    if (passwordValue.length < 8) {
        passwordError.style.display = "block";
        isValid = false;
    } else {
        passwordError.style.display = "none";
    }

    if (passwordValue !== confirmPasswordValue) {
        confirmError.style.display = "block";
        confirmSuccess.style.display = "none";
        isValid = false;
    }

    if (!isValid) {
        e.preventDefault();
    }
});
</script>

</body>
</html>