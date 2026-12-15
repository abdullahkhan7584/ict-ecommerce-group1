
<?php
require_once __DIR__ . '/includes/product-data.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Wishlist | TorqueX</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="css/shop.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/wishlist.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Rajdhani:wght@400;500;600;700&display=swap">

</head>

<body>

<?php include __DIR__ . '/includes/header.php'; ?>

<main class="wishlist-page">

    <section class="wishlist-hero">

        <div class="wishlist-breadcrumb">
            <a href="index.php">Home</a> /
            <a href="shop.php">Shop</a> /
            <span>Wishlist</span>
        </div>

        <span class="wishlist-label">
            YOUR PERSONAL COLLECTION
        </span>

        <h1>MY <span>WISHLIST</span></h1>

        <p>Save your favourite automotive parts for later.</p>

    </section>

    <section class="wishlist-content">

        <div class="wishlist-toolbar">

            <p id="wishlist-count">0 Saved Products</p>

            <button type="button" id="clear-wishlist">

                <i class="fa-solid fa-trash"></i>
                CLEAR WISHLIST

            </button>

        </div>

        <div class="shop-products-grid" id="wishlist-grid" hidden>

            <?php foreach ($products as $product): ?>

                <?php include __DIR__ . '/includes/product-card.php'; ?>

            <?php endforeach; ?>

        </div>

        <div class="wishlist-empty" id="wishlist-empty" hidden>

            <i class="fa-regular fa-heart"></i>

            <h2>YOUR WISHLIST IS EMPTY</h2>

            <p>
                Discover your favourite parts and save them
                to your personal collection.
            </p>

            <a href="shop.php">EXPLORE SHOP</a>

        </div>

        <p id="wishlist-message" role="status"></p>

    </section>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>

<script src="js/main.js"></script>
<script src="js/products.js"></script>
<script src="js/header.js"></script>
<script src="js/footer.js"></script>
<script src="js/wishlist.js"></script>

</body>
</html>
