<?php
require_once __DIR__ . '/config/database.php';

$brand = trim((string) ($_GET['brand'] ?? ''));
$model = trim((string) ($_GET['model'] ?? ''));
$year = filter_input(INPUT_GET, 'year', FILTER_VALIDATE_INT);

if (
    empty($brand) || empty($model) ||
    strlen($brand) > 50 || strlen($model) > 50 ||
    !$year || $year < 2000 || $year > date('Y')
) {
    header('Location: index.php');
    exit;
}

function vpEscape($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Find products mapped to the selected vehicle
$stmt = $pdo->prepare("
    SELECT p.*, MAX(v.verified) AS verified
    FROM products p
    INNER JOIN vehicle_compatibility v
        ON p.id = v.product_id
    WHERE v.car_brand = ?
    AND v.car_model = ?
    AND ? BETWEEN v.year_from AND v.year_to
    GROUP BY p.id
    ORDER BY verified DESC, p.name
");

$stmt->execute([$brand, $model, $year]);
$products = $stmt->fetchAll();

// General accessory fallback
$isFallback = empty($products);

if ($isFallback) {
    $stmt = $pdo->query("
        SELECT *, 0 AS verified
        FROM products
        WHERE id = 8
    ");

    $products = $stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Vehicle Parts | TorqueX</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/shop.css">
    <link rel="stylesheet" href="css/vehicle-parts.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    
</head>

<body>

<?php include __DIR__ . '/includes/header.php'; ?>

<main class="vp-page">

    <section class="vp-hero">

        <span class="vp-label">
            TORQUEX SMART VEHICLE FINDER
        </span>

        <h1>PARTS FOR YOUR VEHICLE</h1>

        <div class="vp-vehicle">
            <i class="fa-solid fa-car"></i>

            <?= vpEscape($brand) ?>
            <?= vpEscape($model) ?>
            <?= vpEscape($year) ?>
        </div>

        <a href="index.php" class="vp-change">
            <i class="fa-solid fa-rotate"></i>
            Change Vehicle
        </a>

    </section>

    <section class="vp-results">

        <div class="vp-heading">

            <h2>
                <?= $isFallback
                    ? 'General Accessories'
                    : 'Recommended Products' ?>
            </h2>

            <span>
                <?= count($products) ?> Products Found
            </span>

        </div>

        <div class="vp-notice">
    <i class="fa-solid fa-circle-info"></i>

    Showing product recommendations for your
    <strong>
        <?= vpEscape($brand) ?>
        <?= vpEscape($model) ?>
        <?= vpEscape($year) ?>
    </strong>.

    These suggestions are not confirmed fitments.
    Check product dimensions, specifications and
    vehicle compatibility before purchasing.
</div>

        <?php if (empty($products)): ?>

            <p>No recommendations are currently available.</p>
            <a href="shop.php">Browse All Products</a>

        <?php endif; ?>

        <div class="vp-grid">

            <?php foreach ($products as $product): ?>

                <article class="vp-card">

                    <div class="vp-image">

                        <img
                            src="<?= vpEscape($product['image']) ?>"
                            alt="<?= vpEscape($product['name']) ?>"
                            loading="lazy"
                        >

                        <span class="vp-tag">
                            <?= $product['verified']
                                ? 'Verified Fitment'
                                : 'Suggested Product' ?>
                        </span>

                    </div>

                    <div class="vp-info">

                        <span class="vp-brand">
                            <?= vpEscape($product['brand']) ?>
                        </span>

                        <h3>
                            <?= vpEscape($product['name']) ?>
                        </h3>

                        <div class="vp-rating">
                            <i class="fa-solid fa-star"></i>
                            <?= vpEscape($product['rating']) ?>
                        </div>

                        <div class="vp-price">
                            Rs. <?= number_format($product['price']) ?>
                        </div>

                        <p class="vp-stock">
                            <?= $product['stock'] > 0
                                ? 'In Stock'
                                : 'Out of Stock' ?>
                        </p>
                        <button
                            type="button"
                            class="shop-add-cart vp-add-cart"
                            data-id="<?= (int) $product['id'] ?>"
                            data-name="<?= vpEscape($product['name']) ?>"
                            data-price="<?= (float) $product['price'] ?>"
                            data-image="<?= vpEscape($product['image']) ?>"
                            data-stock="<?= (int) $product['stock'] ?>"
                            <?= $product['stock'] <= 0 ? 'disabled' : '' ?>
                        >
                            <i class="fa-solid fa-cart-shopping"></i>

                            <?= $product['stock'] > 0
                                ? 'Add to Cart'
                                : 'Out of Stock' ?>
                        </button>
                        <a
                            class="vp-button"
                            href="product.php?id=<?= (int) $product['id'] ?>"
                        >
                            <i class="fa-solid fa-eye"></i>
                            View Product
                        </a>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

        <div class="vp-browse">
            <a href="shop.php">
                Browse All TorqueX Products
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

    </section>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>

<script src="js/main.js"></script>
<script src="js/products.js"></script>
<script src="js/header.js"></script>
<script src="js/footer.js"></script>

</body>
</html>