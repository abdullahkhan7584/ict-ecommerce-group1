
<?php
require_once __DIR__ . '/includes/product-data.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Shopping Cart | TorqueX</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/cart.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Rajdhani:wght@400;500;600;700&display=swap">

</head>

<body>

<?php include __DIR__ . '/includes/header.php'; ?>

<main class="cart-page">

    <section class="cart-hero">

        <div class="cart-breadcrumb">
            <a href="index.php">Home</a> /
            <a href="shop.php">Shop</a> /
            <span>Shopping Cart</span>
        </div>

        <span class="cart-label">YOUR PERFORMANCE COLLECTION</span>

        <h1>SHOPPING <span>CART</span></h1>

        <p>Review your selected automotive parts and accessories.</p>

    </section>

    <section class="cart-layout" id="cart-layout">

        <div class="cart-items-panel">

            <div class="cart-panel-heading">

                <h2>YOUR ITEMS</h2>

                <button type="button" id="clear-cart">
                    <i class="fa-solid fa-trash"></i>
                    Clear Cart
                </button>

            </div>

            <div id="cart-items"></div>

            <a href="shop.php" class="continue-shopping">

                <i class="fa-solid fa-arrow-left"></i>
                CONTINUE SHOPPING

            </a>

        </div>

        <aside class="cart-summary">

            <h2>ORDER SUMMARY</h2>

            <div class="cart-summary-row">
                <span>Total Items</span>
                <strong id="summary-items">0</strong>
            </div>

            <div class="cart-summary-row">
                <span>Subtotal</span>
                <strong id="cart-subtotal">Rs. 0</strong>
            </div>

            <div class="cart-summary-row">
                <span>Delivery Charges</span>
                <strong id="cart-delivery">Rs. 0</strong>
            </div>

            <div class="cart-delivery-notice">

                <i class="fa-solid fa-truck-fast"></i>

                <p id="delivery-message">
                    Free delivery on orders of Rs. 20,000 or more.
                </p>

            </div>

            <div class="cart-grand-total">
                <span>Estimated Total</span>
                <strong id="cart-total">Rs. 0</strong>
            </div>

            <button type="button" id="checkout-button">

                PROCEED TO CHECKOUT

                <i class="fa-solid fa-arrow-right"></i>

            </button>

            <div class="cart-security-note">

                <i class="fa-solid fa-shield-halved"></i>
                Demonstration shopping system

            </div>

            <p class="cart-disclaimer">
                Prices and delivery charges are demonstration values.
            </p>

        </aside>

    </section>

    <!-- Empty Cart -->

    <section class="empty-cart" id="empty-cart" hidden>

        <i class="fa-solid fa-cart-shopping"></i>

        <h2>YOUR CART IS EMPTY</h2>

        <p>Explore our automotive collection and upgrade your ride.</p>

        <a href="shop.php">EXPLORE SHOP</a>

    </section>

    <p id="cart-message" role="status"></p>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>

<!-- Provide catalogue information to JavaScript -->

<script type="application/json" id="cart-catalogue">
<?= json_encode(
    array_values($products),
    JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
) ?>
</script>

<script src="js/main.js"></script>
<script src="js/products.js"></script>
<script src="js/header.js"></script>
<script src="js/footer.js"></script>
<script src="js/cart.js"></script>

</body>
</html>
