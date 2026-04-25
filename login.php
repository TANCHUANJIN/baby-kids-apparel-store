<?php
session_start();
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['avatar'] = $row['avatar'];
            $user_id = $row['id'];
            $count_result = mysqli_query($conn, "SELECT SUM(quantity) AS total_qty FROM cart WHERE user_id='$user_id'");
            $count_row = mysqli_fetch_assoc($count_result);
            $_SESSION['cart_count'] = $count_row['total_qty'] ? $count_row['total_qty'] : 0;

            header("Location: home.php");
            exit();
        } else {
            $error = "Incorrect password";
        }
    } else {
        $error = "Email not found";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Little&Co.</title>
    <style>
      * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #fff7fb 0%, #ffe9f2 45%, #fffdfd 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #222;
            overflow-x: hidden;
        }

        .login-wrapper {
            width: 100%;
            max-width: 1200px;
            padding: 30px 20px;
        }

        .login-layout {
            display: grid;
            grid-template-columns: 1.1fr 0.95fr;
            gap: 28px;
            align-items: center;
        }

        .login-left {
            padding: 20px 10px 20px 10px;
        }

        .brand-badge {
            display: inline-block;
            background: #fff;
            color: #ff4fa0;
            padding: 8px 14px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 18px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.05);
        }

        .brand-title {
            margin: 0 0 14px;
            font-size: 52px;
            line-height: 1.1;
            color: #1f1f1f;
        }

        .brand-text {
            margin: 0 0 22px;
            max-width: 560px;
            color: #666;
            font-size: 15px;
            line-height: 1.8;
        }

        .brand-features {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .brand-features span {
            background: rgba(255,255,255,0.85);
            border: 1px solid #f3d9e5;
            color: #555;
            padding: 10px 14px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 700;
            box-shadow: 0 6px 16px rgba(0,0,0,0.04);
        }

        .login-box {
            background: rgba(255,255,255,0.96);
            border: 1px solid #f3dfe8;
            border-radius: 30px;
            padding: 34px 30px;
            box-shadow: 0 18px 38px rgba(0,0,0,0.08);
            backdrop-filter: blur(6px);
        }

        .logo-line {
            text-align: center;
            margin-bottom: 16px;
        }

        .logo-line a {
            text-decoration: none;
            font-size: 30px;
            font-weight: 800;
            color: #1f1f1f;
        }

        .logo-line span {
            color: #ff5aa5;
        }

        .login-title {
            margin: 0 0 8px;
            text-align: center;
            font-size: 34px;
            color: #1f1f1f;
        }

        .login-subtitle {
            margin: 0 0 24px;
            text-align: center;
            color: #777;
            font-size: 14px;
            line-height: 1.6;
        }

        .error-msg {
            margin: 0 0 18px;
            background: #fff1f5;
            border: 1px solid #ffd5e3;
            color: #d63384;
            padding: 12px 14px;
            border-radius: 14px;
            font-size: 14px;
            font-weight: 700;
            text-align: center;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 700;
            color: #333;
        }

        .form-group input {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #ddd;
            border-radius: 16px;
            font-size: 15px;
            outline: none;
            transition: 0.3s ease;
            background: #fff;
        }

        .form-group input:focus {
            border-color: #ff5aa5;
            box-shadow: 0 0 0 4px rgba(255, 90, 165, 0.10);
        }

        .login-btn {
            width: 100%;
            border: none;
            border-radius: 16px;
            background: linear-gradient(135deg, #111 0%, #2e2e2e 100%);
            color: #fff;
            padding: 15px 18px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s ease;
            margin-top: 4px;
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 22px rgba(0,0,0,0.12);
        }

        .bottom-links {
            margin-top: 22px;
            text-align: center;
        }

        .bottom-links p {
            margin: 0 0 10px;
            color: #666;
            font-size: 14px;
        }

        .bottom-links a {
            color: #d63384;
            text-decoration: none;
            font-weight: 700;
            transition: 0.3s ease;
        }

        .bottom-links a:hover {
            text-decoration: underline;
        }

        .forgot-link {
            display: inline-block;
            margin-top: 4px;
            font-size: 14px;
        }

        @media (max-width: 920px) {
            .login-layout {
                grid-template-columns: 1fr;
            }

            .login-left {
                text-align: center;
                padding-bottom: 0;
            }

            .brand-text {
                margin-left: auto;
                margin-right: auto;
            }

            .brand-features {
                justify-content: center;
            }

            .brand-title {
                font-size: 40px;
            }
        }

        @media (max-width: 520px) {
            .login-box {
                padding: 26px 20px;
                border-radius: 24px;
            }

            .brand-title {
                font-size: 32px;
            }

            .login-title {
                font-size: 28px;
            }
        }
</style>
</head>
<body>

<div class="login-wrapper">
    <div class="login-layout">

        <div class="login-left">
            <span class="brand-badge">Little&Co.</span>
            <h1 class="brand-title">Welcome Back</h1>
            <p class="brand-text">
                Sign in to continue shopping for adorable baby and kids essentials, manage your account, and enjoy a smooth Little&Co. experience.
            </p>

            <div class="brand-features">
                <span>Soft & Stylish</span>
                <span>Trusted Shopping</span>
                <span>Easy Account Access</span>
            </div>
        </div>

        <div class="login-box">

            <div class="logo-line">
                <a href="home.php">Little<span>&Co.</span></a>
            </div>

            <h1 class="login-title">Login</h1>
            <p class="login-subtitle">If you have an account with us, please sign in below.</p>

            <?php if (!empty($error)): ?>
                <p class="error-msg"><?php echo htmlspecialchars($error); ?></p>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Email address</label>
                    <input type="email" name="email" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>

                <button type="submit" class="login-btn">Sign In</button>
            </form>

            <div class="bottom-links">
                <p>Don’t have an account? <a href="register.php">Create an account</a></p>
                <a href="forgot_password.php" class="forgot-link">Forgot your password?</a>
            </div>

        </div>
    </div>
</div>

</body>
</html>