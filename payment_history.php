<?php session_start(); ?>

<?php if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
} ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment History</title>
    <link rel="stylesheet" href="css/payment_history.css">
</head>
<body>

<?php include 'header.php'; ?>

<main>
    <h1>Your Payment History</h1>
    <ul>
        <li>Payment #12345 - Date: 2026-04-01 - Amount: RM1000</li>
        <li>Payment #12346 - Date: 2026-03-15 - Amount: RM500</li>
    </ul>
</main>

<?php include 'footer.php'; ?>

</body>
</html>