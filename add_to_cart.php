<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>
        alert('Please login first');
        window.location='login.php';
    </script>";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "<script>
        alert('Invalid request');
        window.location='home.php';
    </script>";
    exit();
}

$user_id = $_SESSION['user_id'];
$product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
$color = isset($_POST['color']) ? trim($_POST['color']) : '';
$size = isset($_POST['size']) ? trim($_POST['size']) : 'Standard';
$quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 0;

if ($product_id <= 0 || $color === '' || $quantity <= 0) {
    echo "<script>
        alert('Missing data');
        window.history.back();
    </script>";
    exit();
}

$sql = "SELECT * FROM products WHERE id = $product_id LIMIT 1";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

$product = mysqli_fetch_assoc($result);

if (!$product) {
    echo "<script>
        alert('Product not found');
        window.location='home.php';
    </script>";
    exit();
}

/* 根据颜色配对应图片 */
$image = $product['image1'];

if ($color == $product['color1']) {
    $image = $product['image1'];
} elseif ($color == $product['color2']) {
    $image = $product['image2'];
} elseif ($color == $product['color3']) {
    $image = $product['image3'];
}

/* 先检查 cart table 里有没有一样的 product + color + size */
$check_sql = "SELECT * FROM cart 
              WHERE user_id='$user_id' 
              AND product_id='$product_id' 
              AND color='$color' 
              AND size='$size' 
              LIMIT 1";

$check_result = mysqli_query($conn, $check_sql);

if (!$check_result) {
    die("Check query failed: " . mysqli_error($conn));
}

if (mysqli_num_rows($check_result) > 0) {
    $existing = mysqli_fetch_assoc($check_result);
    $new_qty = $existing['quantity'] + $quantity;

    $update_sql = "UPDATE cart 
                   SET quantity='$new_qty'
                   WHERE id='{$existing['id']}'";

    $update_result = mysqli_query($conn, $update_sql);

    if (!$update_result) {
        die("Update failed: " . mysqli_error($conn));
    }

} else {
    $product_name = mysqli_real_escape_string($conn, $product['name']);
    $product_price = (float)$product['price'];
    $product_image = mysqli_real_escape_string($conn, $image);
    $category = mysqli_real_escape_string($conn, $product['category']);
    $color_safe = mysqli_real_escape_string($conn, $color);
    $size_safe = mysqli_real_escape_string($conn, $size);

    $insert_sql = "INSERT INTO cart 
        (user_id, product_id, product_name, product_price, product_image, category, color, size, quantity)
        VALUES 
        ('$user_id', '$product_id', '$product_name', '$product_price', '$product_image', '$category', '$color_safe', '$size_safe', '$quantity')";

    $insert_result = mysqli_query($conn, $insert_sql);

    if (!$insert_result) {
        die("Insert failed: " . mysqli_error($conn));
    }
}

/* 更新 header 右上角 cart count */
$count_result = mysqli_query($conn, "SELECT SUM(quantity) AS total_qty FROM cart WHERE user_id='$user_id'");

if (!$count_result) {
    die("Count query failed: " . mysqli_error($conn));
}

$count_row = mysqli_fetch_assoc($count_result);
$_SESSION['cart_count'] = $count_row['total_qty'] ? (int)$count_row['total_qty'] : 0;

echo "<script>
    alert('Added to cart!');
    window.location='cart.php';
</script>";
exit();
?>