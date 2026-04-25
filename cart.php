<?php
session_start();
include 'config.php';
include 'header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* -----------------------------
   UPDATE QUANTITY / REMOVE
------------------------------ */
if (isset($_GET['action']) && isset($_GET['id'])) {
    $cart_id = (int) $_GET['id'];

    $check_sql = "SELECT * FROM cart WHERE id='$cart_id' AND user_id='$user_id' LIMIT 1";
    $check_result = mysqli_query($conn, $check_sql);

    if ($check_result && mysqli_num_rows($check_result) > 0) {
        $item = mysqli_fetch_assoc($check_result);

        if ($_GET['action'] === 'plus') {
            $new_qty = $item['quantity'] + 1;
            mysqli_query($conn, "UPDATE cart SET quantity='$new_qty' WHERE id='$cart_id'");
        }

        if ($_GET['action'] === 'minus') {
            $new_qty = $item['quantity'] - 1;

            if ($new_qty <= 0) {
                mysqli_query($conn, "DELETE FROM cart WHERE id='$cart_id'");
            } else {
                mysqli_query($conn, "UPDATE cart SET quantity='$new_qty' WHERE id='$cart_id'");
            }
        }

        if ($_GET['action'] === 'remove') {
            mysqli_query($conn, "DELETE FROM cart WHERE id='$cart_id'");
        }
    }

    /* 更新右上角 cart count */
    $count_result = mysqli_query($conn, "SELECT SUM(quantity) AS total_qty FROM cart WHERE user_id='$user_id'");
    $count_row = mysqli_fetch_assoc($count_result);
    $_SESSION['cart_count'] = $count_row['total_qty'] ? (int)$count_row['total_qty'] : 0;

    header("Location: cart.php");
    exit();
}

/* -----------------------------
   GET CART ITEMS FROM DATABASE
------------------------------ */
$cart_result = mysqli_query($conn, "SELECT * FROM cart WHERE user_id='$user_id' ORDER BY id DESC");

if (!$cart_result) {
    die("Cart query failed: " . mysqli_error($conn));
}

$cart_items = [];
while ($row = mysqli_fetch_assoc($cart_result)) {
    $cart_items[] = $row;
}

/* 更新 cart count */
$count_result = mysqli_query($conn, "SELECT SUM(quantity) AS total_qty FROM cart WHERE user_id='$user_id'");
$count_row = mysqli_fetch_assoc($count_result);
$_SESSION['cart_count'] = $count_row['total_qty'] ? (int)$count_row['total_qty'] : 0;
?>

<link rel="stylesheet" href="css\cart.css">

<main class="cart-page">
    <h1 class="cart-title">Shopping Cart</h1>
    <p class="cart-subtitle">Review the products you added to your cart.</p>

    <?php if (empty($cart_items)) : ?>
        <div class="empty-cart">
            <h3>Your cart is empty</h3>
            <p>You have not added any products yet.</p>
            <a href="home.php" class="shop-btn">Continue Shopping</a>
        </div>
    <?php else : ?>

        <div class="cart-list">
            <?php
            $grandTotal = 0;

            foreach ($cart_items as $item) :
                $price = (float)$item['product_price'];
                $quantity = (int)$item['quantity'];
                $total = $price * $quantity;
                $grandTotal += $total;
            ?>
                <div class="cart-item">
                    <img src="<?php echo htmlspecialchars($item['product_image']); ?>" alt="Product Image">

                    <div class="item-info">
                        <h3><?php echo htmlspecialchars($item['product_name']); ?></h3>
                        <p>Category: <?php echo htmlspecialchars($item['category']); ?></p>
                        <p>Color: <?php echo htmlspecialchars($item['color']); ?></p>
                        <p>Size: <?php echo htmlspecialchars($item['size']); ?></p>

                        <div class="qty-row">
                            <a href="cart.php?action=minus&id=<?php echo $item['id']; ?>" class="qty-btn">−</a>
                            <span class="qty-number"><?php echo $quantity; ?></span>
                            <a href="cart.php?action=plus&id=<?php echo $item['id']; ?>" class="qty-btn">+</a>
                        </div>
                    </div>

                    <div class="item-right">
                        <div class="item-price">RM<?php echo number_format($price, 2); ?></div>
                        <div class="item-total">Total: RM<?php echo number_format($total, 2); ?></div>

                        <a href="cart.php?action=remove&id=<?php echo $item['id']; ?>" class="remove-btn" onclick="return confirm('Remove this item from cart?')">
                            Remove
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="cart-summary">
            <div class="summary-text">
                <h3>Cart Summary</h3>
                <p>Total amount for all selected items.</p>
            </div>

            <div class="summary-total">
                RM<?php echo number_format($grandTotal, 2); ?>
            </div>

            <div class="summary-actions">
                <a href="home.php" class="continue-btn">Continue Shopping</a>
                <a href="#" class="checkout-btn" onclick="alert('Payment page will be handled by your teammate.')">Proceed to Payment</a>
            </div>
        </div>
<link rel="stylesheet" href="css\cart.css">
    <?php endif; ?>
</main>

<?php include 'footer.php'; ?>