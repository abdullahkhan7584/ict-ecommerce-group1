
<?php

// Featured product information

$featuredProducts = [

    [
        "id" => 1,
        "name" => "Performance Turbocharger",
        "category" => "Engine & Performance",
        "price" => 45000,
        "old_price" => 55000,
        "image" => "turbocharger.jpg",
        "rating" => 4.8,
        "badge" => "18% OFF"
    ],

    [
        "id" => 2,
        "name" => "Ceramic Brake Pads",
        "category" => "Braking System",
        "price" => 8500,
        "old_price" => 10000,
        "image" => "brake-pads.jpg",
        "rating" => 4.7,
        "badge" => "15% OFF"
    ],

    [
        "id" => 3,
        "name" => "Adjustable Coilovers",
        "category" => "Suspension",
        "price" => 65000,
        "old_price" => 75000,
        "image" => "coilovers.jpg",
        "rating" => 4.9,
        "badge" => "BESTSELLER"
    ],

    [
        "id" => 4,
        "name" => "18-inch Alloy Wheels",
        "category" => "Wheels & Tyres",
        "price" => 85000,
        "old_price" => 95000,
        "image" => "alloy-wheels.jpg",
        "rating" => 4.8,
        "badge" => "NEW"
    ],

    [
        "id" => 5,
        "name" => "LED Headlights",
        "category" => "Lighting & Electrical",
        "price" => 18500,
        "old_price" => 22000,
        "image" => "headlights.jpg",
        "rating" => 4.6,
        "badge" => "16% OFF"
    ],

    [
        "id" => 6,
        "name" => "Carbon Fibre Steering Wheel",
        "category" => "Interior & Accessories",
        "price" => 28000,
        "old_price" => 32000,
        "image" => "steering-wheel.jpg",
        "rating" => 4.9,
        "badge" => "PREMIUM"
    ],

    [
        "id" => 7,
        "name" => "Performance Air Filter",
        "category" => "Engine & Performance",
        "price" => 4500,
        "old_price" => 5500,
        "image" => "air-filter.jpg",
        "rating" => 4.5,
        "badge" => "18% OFF"
    ],

    [
        "id" => 8,
        "name" => "HD Dash Camera",
        "category" => "Interior & Accessories",
        "price" => 12500,
        "old_price" => 15000,
        "image" => "dashcam.jpg",
        "rating" => 4.7,
        "badge" => "NEW"
    ]

];

?>

<!-- Featured Products Section -->

<section class="featured-products" id="featured-products">

    <div class="products-heading">

        <span class="section-label">
            HANDPICKED FOR PERFORMANCE
        </span>

        <h2>FEATURED <span>PRODUCTS</span></h2>

        <p>
            Upgrade your drive with our most popular parts.
        </p>

    </div>

    <div class="products-grid">

        <?php foreach ($featuredProducts as $product): ?>

            <article class="product-card"
                     data-id="<?= $product['id'] ?>">

                <!-- Product Image -->

                <div class="product-image">

                    <span class="product-badge">
                        <?= $product['badge'] ?>
                    </span>

                    <button type="button"
                            class="wishlist-btn"
                            data-id="<?= $product['id'] ?>"
                            aria-label="Add to wishlist"
                            aria-pressed="false">

                        <i class="fa-regular fa-heart"></i>

                    </button>

                    <?php
                    $imagePath = "assets/images/products/"
                                 . $product['image'];
                    ?>

                    <?php if (is_file(__DIR__ . "/../" . $imagePath)): ?>

                        <img src="<?= $imagePath ?>"
                             alt="<?= htmlspecialchars($product['name']) ?>"
                             loading="lazy">

                    <?php else: ?>

                        <div class="product-placeholder">
                            <i class="fa-solid fa-gears"></i>
                            <span>TorqueX</span>
                        </div>

                    <?php endif; ?>

                </div>

                <!-- Product Information -->

                <div class="product-info">

                    <span class="product-category">
                        <?= $product['category'] ?>
                    </span>

                    <h3 class="product-name">
                        <?= $product['name'] ?>
                    </h3>

                    <div class="product-rating">

                        <i class="fa-solid fa-star"></i>

                        <span><?= $product['rating'] ?> / 5</span>

                    </div>

                    <div class="product-prices">

                        <span class="current-price">
                            Rs. <?= number_format($product['price']) ?>
                        </span>

                        <del class="old-price">
                            Rs. <?= number_format($product['old_price']) ?>
                        </del>

                    </div>

                    <!-- Add to Cart Button -->

                    <button type="button"
                            class="add-to-cart"
                            data-id="<?= $product['id'] ?>"
                            data-name="<?= htmlspecialchars($product['name'], ENT_QUOTES) ?>"
                            data-price="<?= $product['price'] ?>"
                            data-image="<?= $imagePath ?>">

                        <i class="fa-solid fa-cart-shopping"></i>

                        ADD TO CART

                    </button>

                </div>

            </article>

        <?php endforeach; ?>

    </div>

    <div class="products-bottom">

        <a href="shop.php" class="btn-secondary">

            VIEW ALL PRODUCTS

            <i class="fa-solid fa-arrow-right"></i>

        </a>

    </div>

</section>
