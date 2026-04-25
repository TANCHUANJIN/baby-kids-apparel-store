<?php
session_start();
include 'config.php';
include 'mailer.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if (mysqli_num_rows($check) > 0) {
        $otp = rand(100000, 999999);
        $expiry = date("Y-m-d H:i:s", strtotime("+5 minutes"));

        mysqli_query($conn, "UPDATE users SET otp_code='$otp', otp_expiry='$expiry' WHERE email='$email'");

        if (sendOTPEmail($email, $otp)) {
            $_SESSION['reset_email'] = $email;
            header("Location: verify_otp.php");
            exit();
        } else {
            $error = "Failed to send OTP email.";
        }
    } else {
        $error = "Email not found.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password | Little&Co.</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            color: #222;
            background:
                radial-gradient(circle at 10% 20%, rgba(255, 210, 230, 0.75) 0%, transparent 25%),
                radial-gradient(circle at 90% 80%, rgba(255, 235, 244, 0.8) 0%, transparent 28%),
                linear-gradient(135deg, #fff8fb 0%, #ffe7f1 45%, #fffdfd 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 28px 20px;
            overflow-x: hidden;
        }

        .forgot-shell {
            width: 100%;
            max-width: 1180px;
        }

        .forgot-layout {
            display: grid;
            grid-template-columns: 1.1fr 0.95fr;
            gap: 34px;
            align-items: center;
        }

        .showcase {
            padding: 20px 8px;
        }

        .brand-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 16px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.82);
            border: 1px solid rgba(255, 255, 255, 0.95);
            box-shadow: 0 10px 24px rgba(0,0,0,0.05);
            color: #ff4fa0;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 20px;
            backdrop-filter: blur(8px);
        }

        .showcase h1 {
            margin: 0 0 16px;
            font-size: 58px;
            line-height: 1.03;
            color: #1f1f1f;
            letter-spacing: -1px;
        }

        .showcase .desc {
            margin: 0 0 24px;
            max-width: 560px;
            color: #666;
            font-size: 15px;
            line-height: 1.9;
        }

        .feature-row {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 26px;
        }

        .feature-row span {
            background: rgba(255,255,255,0.82);
            border: 1px solid #f4d7e4;
            color: #555;
            padding: 10px 15px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 700;
            box-shadow: 0 8px 22px rgba(0,0,0,0.04);
            backdrop-filter: blur(6px);
        }

        .mini-cards {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
            max-width: 520px;
        }

        .mini-card {
            background: rgba(255,255,255,0.78);
            border: 1px solid rgba(255,255,255,0.95);
            border-radius: 22px;
            padding: 18px;
            box-shadow: 0 14px 28px rgba(0,0,0,0.05);
            backdrop-filter: blur(10px);
        }

        .mini-card h3 {
            margin: 0 0 8px;
            font-size: 18px;
            color: #1f1f1f;
        }

        .mini-card p {
            margin: 0;
            color: #777;
            font-size: 13px;
            line-height: 1.7;
        }

        .forgot-card {
            position: relative;
            background: rgba(255,255,255,0.84);
            border: 1px solid rgba(255,255,255,0.95);
            border-radius: 34px;
            padding: 34px 30px;
            box-shadow: 0 24px 60px rgba(0,0,0,0.10);
            backdrop-filter: blur(14px);
            overflow: hidden;
        }

        .forgot-card::before {
            content: "";
            position: absolute;
            top: -70px;
            right: -60px;
            width: 180px;
            height: 180px;
            background: rgba(255, 180, 214, 0.22);
            border-radius: 50%;
        }

        .forgot-card::after {
            content: "";
            position: absolute;
            bottom: -80px;
            left: -70px;
            width: 170px;
            height: 170px;
            background: rgba(255, 233, 242, 0.45);
            border-radius: 50%;
        }

        .card-inner {
            position: relative;
            z-index: 1;
        }

        .logo-line {
            text-align: center;
            margin-bottom: 18px;
        }

        .logo-line a {
            text-decoration: none;
            font-size: 32px;
            font-weight: 800;
            color: #1f1f1f;
            letter-spacing: -0.5px;
        }

        .logo-line span {
            color: #ff5aa5;
        }

        .forgot-title {
            margin: 0 0 8px;
            text-align: center;
            font-size: 36px;
            color: #1f1f1f;
        }

        .forgot-subtitle {
            margin: 0 0 24px;
            text-align: center;
            color: #777;
            font-size: 14px;
            line-height: 1.6;
        }

        .error-msg {
            margin: 0 0 18px;
            background: rgba(255, 241, 245, 0.9);
            border: 1px solid #ffd4e3;
            color: #d63384;
            padding: 13px 14px;
            border-radius: 16px;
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
            border: 1px solid #e5d9de;
            border-radius: 18px;
            padding: 15px 16px;
            font-size: 15px;
            background: rgba(255,255,255,0.92);
            outline: none;
            transition: 0.3s ease;
        }

        .form-group input:focus {
            border-color: #ff69b4;
            box-shadow: 0 0 0 4px rgba(255, 105, 180, 0.12);
            transform: translateY(-1px);
        }

        .send-btn {
            width: 100%;
            border: none;
            border-radius: 18px;
            padding: 15px 18px;
            font-size: 15px;
            font-weight: 700;
            color: #fff;
            background: linear-gradient(135deg, #111 0%, #2d2d2d 100%);
            cursor: pointer;
            transition: 0.3s ease;
            margin-top: 4px;
            box-shadow: 0 14px 26px rgba(0,0,0,0.12);
        }

        .send-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 18px 34px rgba(0,0,0,0.16);
        }

        .bottom-links {
            margin-top: 22px;
            text-align: center;
        }

        .bottom-links p {
            margin: 0;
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

        @media (max-width: 980px) {
            .forgot-layout {
                grid-template-columns: 1fr;
            }

            .showcase {
                text-align: center;
                padding-bottom: 0;
            }

            .showcase .desc {
                margin-left: auto;
                margin-right: auto;
            }

            .feature-row,
            .mini-cards {
                justify-content: center;
                margin-left: auto;
                margin-right: auto;
            }

            .showcase h1 {
                font-size: 44px;
            }
        }

        @media (max-width: 560px) {
            body {
                padding: 18px;
            }

            .forgot-card {
                padding: 26px 20px;
                border-radius: 24px;
            }

            .showcase h1 {
                font-size: 34px;
            }

            .mini-cards {
                grid-template-columns: 1fr;
            }

            .forgot-title {
                font-size: 29px;
            }
        }
    </style>
</head>
<body>

<div class="forgot-shell">
    <div class="forgot-layout">

        <div class="showcase">
            <span class="brand-pill">Little&Co. • Account Recovery</span>
            <h1>Reset your password beautifully</h1>
            <p class="desc">
                Enter your email address and we will send a verification code to help you securely reset your password.
            </p>

            <div class="feature-row">
                <span>Secure OTP</span>
                <span>Fast Recovery</span>
                <span>Simple Process</span>
                <span>Account Protection</span>
            </div>

            <div class="mini-cards">
                <div class="mini-card">
                    <h3>Secure Access</h3>
                    <p>Your account recovery uses a verification code for better protection.</p>
                </div>
                <div class="mini-card">
                    <h3>Quick Reset</h3>
                    <p>Get back into your account smoothly and continue your shopping journey.</p>
                </div>
            </div>
        </div>

        <div class="forgot-card">
            <div class="card-inner">

                <div class="logo-line">
                    <a href="home.php">Little<span>&Co.</span></a>
                </div>

                <h1 class="forgot-title">Forgot Password</h1>
                <p class="forgot-subtitle">Enter your email to receive a verification code</p>

                <?php if (!empty($error)): ?>
                    <p class="error-msg"><?php echo htmlspecialchars($error); ?></p>
                <?php endif; ?>

                <form method="POST">
                    <div class="form-group">
                        <label>Email address</label>
                        <input type="email" name="email" required>
                    </div>

                    <button type="submit" class="send-btn">Send OTP</button>
                </form>

                <div class="bottom-links">
                    <p>Back to <a href="login.php">Login</a></p>
                </div>

            </div>
        </div>

    </div>
</div>

</body>
</html>