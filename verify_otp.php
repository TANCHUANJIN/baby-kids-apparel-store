<?php
session_start();
include 'config.php';

if (!isset($_SESSION['reset_email'])) {
    header("Location: forgot_password.php");
    exit();
}

$email = $_SESSION['reset_email'];
$error = "";

if (isset($_POST['verify_otp'])) {
    $otp = mysqli_real_escape_string($conn, $_POST['otp']);

    $result = mysqli_query($conn, "
        SELECT * FROM users
        WHERE email='$email'
        AND otp_code='$otp'
    ");

    if (mysqli_num_rows($result) > 0) {
        $_SESSION['otp_verified'] = true;
        header("Location: reset_password.php");
        exit();
    } else {
        $error = "Invalid or expired OTP!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify OTP | Little&Co.</title>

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

        .otp-shell {
            width: 100%;
            max-width: 1180px;
        }

        .otp-layout {
            display: grid;
            grid-template-columns: 1fr 0.98fr;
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
            background: rgba(255,255,255,0.82);
            border: 1px solid rgba(255,255,255,0.95);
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
            line-height: 1.02;
            letter-spacing: -1.2px;
            color: #1f1f1f;
        }

        .showcase .desc {
            margin: 0 0 24px;
            max-width: 560px;
            color: #666;
            font-size: 15px;
            line-height: 1.9;
        }

        .feature-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 26px;
        }

        .feature-pills span {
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
            max-width: 540px;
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

        .otp-card {
            position: relative;
            background: rgba(255,255,255,0.84);
            border: 1px solid rgba(255,255,255,0.95);
            border-radius: 34px;
            padding: 34px 30px;
            box-shadow: 0 24px 60px rgba(0,0,0,0.10);
            backdrop-filter: blur(14px);
            overflow: hidden;
        }

        .otp-card::before {
            content: "";
            position: absolute;
            top: -70px;
            right: -60px;
            width: 180px;
            height: 180px;
            background: rgba(255, 180, 214, 0.22);
            border-radius: 50%;
        }

        .otp-card::after {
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
            font-size: 34px;
            font-weight: 900;
            color: #1f1f1f;
            letter-spacing: -0.5px;
        }

        .logo-line span {
            color: #ff5aa5;
        }

        .page-title {
            margin: 0 0 8px;
            text-align: center;
            font-size: 38px;
            color: #1f1f1f;
        }

        .page-subtitle {
            margin: 0 0 18px;
            text-align: center;
            color: #777;
            font-size: 14px;
            line-height: 1.6;
        }

        .email-note {
            text-align: center;
            margin: 0 0 22px;
            color: #666;
            font-size: 14px;
            line-height: 1.7;
        }

        .email-note strong {
            color: #d63384;
        }

        .error-msg {
            margin: 0 0 18px;
            padding: 13px 14px;
            border-radius: 16px;
            font-size: 14px;
            font-weight: 700;
            text-align: center;
            background: rgba(255, 241, 245, 0.9);
            border: 1px solid #ffd4e3;
            color: #d63384;
        }

        .otp-form {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 800;
            color: #333;
        }

        .form-group input {
            width: 100%;
            padding: 16px 18px;
            border-radius: 18px;
            border: 1px solid #e8dbe1;
            background: rgba(255,255,255,0.92);
            font-size: 20px;
            letter-spacing: 6px;
            text-align: center;
            outline: none;
            transition: 0.28s ease;
            font-weight: 800;
        }

        .form-group input:focus {
            border-color: #ff69b4;
            box-shadow: 0 0 0 4px rgba(255, 105, 180, 0.12);
            transform: translateY(-1px);
        }

        .helper-text {
            margin-top: 8px;
            color: #888;
            font-size: 12px;
            line-height: 1.55;
            text-align: center;
        }

        .verify-btn {
            width: 100%;
            border: none;
            border-radius: 20px;
            padding: 16px 18px;
            background: linear-gradient(135deg, #111 0%, #2d2d2d 100%);
            color: #fff;
            font-size: 15px;
            font-weight: 800;
            cursor: pointer;
            transition: 0.3s ease;
            box-shadow: 0 16px 28px rgba(0,0,0,0.12);
        }

        .verify-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 34px rgba(0,0,0,0.16);
        }

        .bottom-links {
            text-align: center;
            margin-top: 18px;
            color: #666;
            font-size: 14px;
        }

        .bottom-links a {
            color: #d63384;
            text-decoration: none;
            font-weight: 800;
        }

        .bottom-links a:hover {
            text-decoration: underline;
        }

        @media (max-width: 1050px) {
            .otp-layout {
                grid-template-columns: 1fr;
            }

            .showcase {
                text-align: center;
            }

            .showcase .desc {
                margin-left: auto;
                margin-right: auto;
            }

            .feature-pills,
            .mini-cards {
                justify-content: center;
                margin-left: auto;
                margin-right: auto;
            }

            .showcase h1 {
                font-size: 44px;
            }
        }

        @media (max-width: 700px) {
            body {
                padding: 18px;
            }

            .otp-card {
                padding: 26px 20px;
                border-radius: 26px;
            }

            .showcase h1 {
                font-size: 34px;
            }

            .mini-cards {
                grid-template-columns: 1fr;
            }

            .page-title {
                font-size: 30px;
            }

            .form-group input {
                font-size: 18px;
                letter-spacing: 4px;
            }
        }
    </style>
</head>
<body>

<div class="otp-shell">
    <div class="otp-layout">

        <div class="showcase">
            <span class="brand-pill">Little&Co. • Verify OTP</span>
            <h1>Verify your code beautifully</h1>
            <p class="desc">
                Enter the verification code sent to your email so we can confirm your identity and continue your secure password reset process.
            </p>

            <div class="feature-pills">
                <span>Email Verification</span>
                <span>Secure OTP</span>
                <span>Fast Recovery</span>
                <span>Safe Access</span>
            </div>

            <div class="mini-cards">
                <div class="mini-card">
                    <h3>Safe Verification</h3>
                    <p>Your OTP helps confirm that only you can continue resetting your password.</p>
                </div>

                <div class="mini-card">
                    <h3>Quick Process</h3>
                    <p>Verify your code and move on to set a brand new secure password for your account.</p>
                </div>
            </div>
        </div>

        <div class="otp-card">
            <div class="card-inner">

                <div class="logo-line">
                    <a href="home.php">Little<span>&Co.</span></a>
                </div>

                <h1 class="page-title">Verify OTP</h1>
                <p class="page-subtitle">Enter the code sent to your email</p>

                <p class="email-note">
                    Email: <strong><?php echo htmlspecialchars($email); ?></strong>
                </p>

                <?php if (!empty($error)): ?>
                    <p class="error-msg"><?php echo htmlspecialchars($error); ?></p>
                <?php endif; ?>

                <form method="POST" class="otp-form">
                    <div class="form-group">
                        <label>Enter OTP</label>
                        <input type="text" name="otp" maxlength="6" required>
                        <p class="helper-text">Please enter the 6-digit verification code.</p>
                    </div>

                    <button type="submit" name="verify_otp" class="verify-btn">Verify</button>
                </form>

                <div class="bottom-links">
                    Back to <a href="forgot_password.php">Forgot Password</a>
                </div>

            </div>
        </div>

    </div>
</div>

</body>
</html>