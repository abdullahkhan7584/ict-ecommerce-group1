
<?php

require_once __DIR__ . '/includes/product-data.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

$product = getProductById($id);

if (!$product) {
    http_response_code(404);
    exit('Product not found. <a href="shop.php">Return to Shop</a>');
}

$discount = getProductDiscount($product);
$relatedProducts = getRelatedProducts($id, 4);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($product['name']) ?> | TorqueX</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="css/shop.css">
    <link rel="stylesheet" href="css/product-detail.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/header.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Rajdhani:wght@400;500;600;700&display=swap">

</head>

<body>

<?php include __DIR__ . '/includes/header.php'; ?>

<main class="product-page">

    <div class="product-breadcrumb">

        <a href="index.php">Home</a> /
        <a href="shop.php">Shop</a> /

        <a href="shop.php?category=<?= urlencode($product['category']) ?>">
            <?= htmlspecialchars($product['category']) ?>
        </a> /

        <span><?= htmlspecialchars($product['name']) ?></span>

    </div>

    <section class="product-detail-layout">

        <!-- Product Image -->

        <div class="product-gallery">

            <img src="<?= htmlspecialchars($product['image']) ?>"
                 alt="<?= htmlspecialchars($product['name']) ?>">

            <?php if ($discount > 0): ?>

                <span class="product-discount">
                    SAVE <?= $discount ?>%
                </span>

            <?php endif; ?>

        </div>

        <!-- Product Information -->

        <div class="product-details">

            <span class="product-brand">
                <?= htmlspecialchars($product['brand']) ?>
            </span>

            <h1><?= htmlspecialchars($product['name']) ?></h1>

            <div class="detail-rating">

                <i class="fa-solid fa-star"></i>

                <?= $product['rating'] ?> / 5

                <span> | SKU: TX-<?= str_pad($id, 4, '0', STR_PAD_LEFT) ?></span>

            </div>

            <div class="detail-price">

                <strong>
                    <?= formatProductPrice($product['price']) ?>
                </strong>

                <del>
                    <?= formatProductPrice($product['old_price']) ?>
                </del>

            </div>

            <p class="product-description">

                <?= htmlspecialchars($product['description']) ?>

            </p>

            <?php if ($product['stock'] > 0): ?>

                <p class="detail-stock available">

                    <i class="fa-solid fa-circle-check"></i>

                    In Stock — <?= $product['stock'] ?> Available

                </p>

            <?php else: ?>

                <p class="detail-stock unavailable">

                    <i class="fa-solid fa-circle-xmark"></i>

                    Currently Out of Stock

                </p>

            <?php endif; ?>

            <!-- Quantity -->

            <label for="product-quantity">Quantity</label>

            <div class="quantity-selector">

                <button type="button" id="quantity-minus">−</button>

                <input type="number"
                       id="product-quantity"
                       value="1"
                       min="1"
                       max="<?= max(1, $product['stock']) ?>"
                       readonly>

                <button type="button" id="quantity-plus">+</button>

            </div>

            <div class="detail-actions">

                <button type="button"
                        id="detail-add-cart"
                        data-id="<?= $product['id'] ?>"
                        data-name="<?= htmlspecialchars($product['name']) ?>"
                        data-price="<?= $product['price'] ?>"
                        data-image="<?= htmlspecialchars($product['image']) ?>"
                        data-stock="<?= $product['stock'] ?>"
                        <?= $product['stock'] <= 0 ? 'disabled' : '' ?>>

                    <i class="fa-solid fa-cart-shopping"></i>

                    ADD TO CART

                </button>

                <button type="button"
                        id="detail-wishlist"
                        data-id="<?= $product['id'] ?>"
                        aria-label="Toggle wishlist"
                        aria-pressed="false">

                    <i class="fa-regular fa-heart"></i>

                </button>

            </div>

            <p id="product-message" role="status"></p>

            <div class="product-notice">

                <i class="fa-solid fa-circle-info"></i>

                Verify vehicle compatibility before purchasing.
                Prices and stock are demonstration values.

            </div>

        </div>

    </section>

    <!-- Technical Specifications -->

    <section class="product-specifications">

        <h2>TECHNICAL <span>SPECIFICATIONS</span></h2>

        <table>

            <?php foreach ($product['specifications'] as $key => $value): ?>

                <tr>

                    <th scope="row"><?= htmlspecialchars($key) ?></th>

                    <td><?= htmlspecialchars($value) ?></td>

                </tr>

            <?php endforeach; ?>

        </table>

    </section>

    <!-- Related Products -->

    <section class="related-products">

        <h2>RELATED <span>PRODUCTS</span></h2>

        <div class="shop-products-grid">

            <?php foreach ($relatedProducts as $product): ?>

                <?php include __DIR__ . '/includes/product-card.php'; ?>

            <?php endforeach; ?>

        </div>

    </section>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>

<script src="js/main.js"></script>
<script src="js/products.js"></script>
<script src="js/header.js"></script>
<script src="js/footer.js"></script>
<script src="js/product.js"></script>

</body>
</html>
