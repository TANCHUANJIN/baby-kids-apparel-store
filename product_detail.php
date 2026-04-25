<?php
session_start();
include 'config.php';
include 'header.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Product not found.");
}

$id = (int) $_GET['id'];

$sql = "SELECT * FROM products WHERE id = $id LIMIT 1";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

$product = mysqli_fetch_assoc($result);

if (!$product) {
    die("Product not found.");
}
?>
<link rel="stylesheet" href="css/product_details.css">


<main class="product-detail-page">
    <div class="detail-card">

        <div class="image-section">
            <div class="main-image-box">
                <img id="mainImage" src="<?php echo htmlspecialchars($product['image1']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
            </div>

            <div class="thumbnail-row">
                <img src="<?php echo htmlspecialchars($product['image1']); ?>" alt="" onclick="changeImage(this.src)">
                <img src="<?php echo htmlspecialchars($product['image2']); ?>" alt="" onclick="changeImage(this.src)">
                <img src="<?php echo htmlspecialchars($product['image3']); ?>" alt="" onclick="changeImage(this.src)">
            </div>
        </div>

        <div class="info-section">
            <span class="category-badge"><?php echo htmlspecialchars($product['category']); ?></span>
            <h1 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h1>
            <p class="product-price">RM<?php echo number_format($product['price'], 2); ?></p>
            <p class="product-description"><?php echo htmlspecialchars($product['description']); ?></p>

            <form method="POST" action="add_to_cart.php" class="add-cart-form">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">

                <div class="option-group">
                    <label for="color">Color</label>
                    <select name="color" id="color" required onchange="changeImageByColor()">
                     <option value="<?php echo htmlspecialchars($product['color1']); ?>"><?php echo htmlspecialchars($product['color1']); ?></option>
                     <option value="<?php echo htmlspecialchars($product['color2']); ?>"><?php echo htmlspecialchars($product['color2']); ?></option>
                     <option value="<?php echo htmlspecialchars($product['color3']); ?>"><?php echo htmlspecialchars($product['color3']); ?></option>
                    </select>
                </div>

                <div class="option-group">
                    <label for="size">Size</label>
                    <select name="size" id="size" required>
                     <?php
                     if (!empty($product['size'])) {
                      $sizes = explode(',', $product['size']);
                      foreach ($sizes as $size) {
                      $size = trim($size);
                      echo "<option value='" . htmlspecialchars($size) . "'>" . htmlspecialchars($size) . "</option>";
                      }
                     } else {
                      echo "<option value='Standard'>Standard</option>";
                     }
                    ?>
                    </select>
                </div>

                <div class="option-group">
                    <label for="quantity">Quantity</label>
                    <input type="number" name="quantity" id="quantity" value="1" min="1" required>
                </div>

                <button type="submit" class="add-cart-btn">Add to Cart</button>
            </form>

            <a href="home.php" class="back-link">← Back to Shop</a>
        </div>

    </div>
</main>

<script>
function changeImage(src) {
    document.getElementById('mainImage').src = src;
}

function changeImageByColor() {
    const selectedColor = document.getElementById('color').value;
    const mainImage = document.getElementById('mainImage');

    const color1 = "<?php echo addslashes($product['color1']); ?>";
    const color2 = "<?php echo addslashes($product['color2']); ?>";
    const color3 = "<?php echo addslashes($product['color3']); ?>";

    const image1 = "<?php echo addslashes($product['image1']); ?>";
    const image2 = "<?php echo addslashes($product['image2']); ?>";
    const image3 = "<?php echo addslashes($product['image3']); ?>";

    if (selectedColor === color1) {
        mainImage.src = image1;
    } else if (selectedColor === color2) {
        mainImage.src = image2;
    } else if (selectedColor === color3) {
        mainImage.src = image3;
    }
}
</script>

<?php include 'footer.php'; ?>