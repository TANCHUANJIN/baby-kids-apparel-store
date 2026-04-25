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
    <title>Order History</title>
    <link rel="stylesheet" href="css/order_history.css">
</head>
<body>

<?php include 'header.php'; ?>

<main>
    <h1>Your Order History</h1>
    <ul>
        <li>Order #12345 - Date: 2026-04-01 - Total: RM1000</li>
        <li>Order #12346 - Date: 2026-03-15 - Total: RM500</li>
    </ul>
</main>

<?php include 'footer.php'; ?>

</body>
</html>