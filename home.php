<?php
session_start();
include 'config.php';
include 'header.php';

$selectedCategory = isset($_GET['category']) ? trim($_GET['category']) : 'All';
$selectedPrice = isset($_GET['price']) ? trim($_GET['price']) : 'All';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

$allowedCategories = [
    'All',
    'Baby Clothing',
    'Kids Clothing',
    'Baby Essentials',
    'Nursery & Safety',
    'Toys & Learning',
    'Travel & Outdoor'
];

if (!in_array($selectedCategory, $allowedCategories)) {
    $selectedCategory = 'All';
}

$sql = "SELECT * FROM products WHERE 1=1";

if ($selectedCategory !== 'All') {
    $safeCategory = mysqli_real_escape_string($conn, $selectedCategory);
    $sql .= " AND category = '$safeCategory'";
}

if ($selectedPrice === 'below50') {
    $sql .= " AND price < 50";
} elseif ($selectedPrice === '50to100') {
    $sql .= " AND price BETWEEN 50 AND 100";
} elseif ($selectedPrice === 'above100') {
    $sql .= " AND price > 100";
}

if (!empty($search)) {
    $safeSearch = mysqli_real_escape_string($conn, $search);
    $sql .= " AND (name LIKE '%$safeSearch%' OR category LIKE '%$safeSearch%' OR description LIKE '%$safeSearch%')";
}

$sql .= " ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

$productCount = mysqli_num_rows($result);
?>

<link rel="stylesheet" href="css/homepage.css">

<main class="shop-wrapper">

    <section class="hero-section">
        <span class="hero-badge">Little&Co.</span>
        <h1 class="hero-title">Shop Baby & Kids Essentials</h1>
        <p class="hero-text">
            Discover stylish clothing, nursery items, toys, travel products, and daily essentials for babies and kids in one lovely place.
        </p>
        <div class="hero-tags">
            <span>Soft & Comfortable</span>
            <span>Daily Essentials</span>
            <span>Cute & Practical</span>
        </div>
    </section>

    <div class="top-row">
        <div>
            <p class="breadcrumb">KIDS & BABY / <?php echo htmlspecialchars($selectedCategory); ?></p>
            <h2 class="section-title">Our Products</h2>
        </div>

        <button class="filter-btn" onclick="toggleFilter()">☰ Filter & Sort</button>
    </div>

    <div class="filter-panel" id="filterPanel">
        <form method="GET" action="" class="filter-form">

            <?php if (!empty($search)) : ?>
                <input type="hidden" name="search" value="<?php echo htmlspecialchars($search); ?>">
            <?php endif; ?>

            <div class="filter-group">
                <label for="category">Category</label>
                <select name="category" id="category">
                    <?php foreach ($allowedCategories as $cat): ?>
                        <option value="<?php echo htmlspecialchars($cat); ?>" <?php echo ($selectedCategory === $cat) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="filter-group">
                <label for="price">Price</label>
                <select name="price" id="price">
                    <option value="All" <?php echo ($selectedPrice === 'All') ? 'selected' : ''; ?>>All</option>
                    <option value="below50" <?php echo ($selectedPrice === 'below50') ? 'selected' : ''; ?>>Below RM50</option>
                    <option value="50to100" <?php echo ($selectedPrice === '50to100') ? 'selected' : ''; ?>>RM50 - RM100</option>
                    <option value="above100" <?php echo ($selectedPrice === 'above100') ? 'selected' : ''; ?>>Above RM100</option>
                </select>
            </div>

            <div class="filter-actions">
                <button type="submit" class="apply-btn">Apply</button>
                <a href="home.php" class="reset-btn">Reset</a>
            </div>
        </form>
    </div>

    <div class="result-bar">
        <span class="result-pill"><?php echo $productCount; ?> product(s)</span>
        <?php if (!empty($search)) : ?>
            <span class="search-note">Search: <strong><?php echo htmlspecialchars($search); ?></strong></span>
        <?php endif; ?>
    </div>

    <section class="product-grid">
        <?php if ($productCount > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <div class="product-card">
                    <div class="product-image-wrap">
                        <img
                            src="<?php echo htmlspecialchars($row['image1']); ?>"
                            alt="<?php echo htmlspecialchars($row['name']); ?>"
                            class="product-image"
                            data-img1="<?php echo htmlspecialchars($row['image1']); ?>"
                            data-img2="<?php echo htmlspecialchars($row['image2']); ?>"
                            data-img3="<?php echo htmlspecialchars($row['image3']); ?>"
                        >
                        <span class="product-badge"><?php echo htmlspecialchars($row['category']); ?></span>
                    </div>

                    <div class="product-info">
                        <h3 class="product-name"><?php echo htmlspecialchars($row['name']); ?></h3>
                        <p class="product-price">RM<?php echo number_format($row['price'], 2); ?></p>

                        <div class="color-pills">
                            <span><?php echo htmlspecialchars($row['color1']); ?></span>
                            <span><?php echo htmlspecialchars($row['color2']); ?></span>
                            <span><?php echo htmlspecialchars($row['color3']); ?></span>
                        </div>

                        <div class="card-actions">
                            <a href="product_detail.php?id=<?php echo $row['id']; ?>" class="view-btn">View Product</a>
                            <a href="product_detail.php?id=<?php echo $row['id']; ?>" class="add-btn">Add to Cart</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="no-product">
                <h3>No products found</h3>
                <p>Try another category or price range.</p>
            </div>
        <?php endif; ?>
    </section>

</main>

<script>
function toggleFilter() {
    document.getElementById("filterPanel").classList.toggle("show");
}

document.querySelectorAll('.product-image').forEach(img => {
    const images = [img.dataset.img1, img.dataset.img2, img.dataset.img3].filter(Boolean);
    let index = 0;

    if (images.length > 1) {
        setInterval(() => {
            index = (index + 1) % images.length;
            img.src = images[index];
        }, 2200);
    }
});
</script>

<?php include 'footer.php'; ?>
</body>
</html>