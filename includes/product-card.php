
<?php
$discount = getProductDiscount($product);
?>

<div class="shop-product-card"
     data-id="<?= $product['id'] ?>">

    <div class="shop-product-image">

        <a href="product.php?id=<?= $product['id'] ?>">

            <img
                src="<?= htmlspecialchars($product['image']) ?>"
                alt="<?= htmlspecialchars($product['name']) ?>"
                loading="lazy"
            >

        </a>

        <?php if ($discount > 0): ?>

            <span class="shop-discount">
                -<?= $discount ?>%
            </span>

        <?php endif; ?>

        <button type="button"
                class="shop-wishlist"
                aria-label="Add to wishlist">

            <i class="far fa-heart"></i>

        </button>

    </div>

    <div class="shop-product-info">

        <span class="shop-product-category">
            <?= htmlspecialchars($product['category']) ?>
        </span>

        <a class="shop-product-name"
           href="product.php?id=<?= $product['id'] ?>">

            <?= htmlspecialchars($product['name']) ?>

        </a>

        <div class="shop-rating">

            <i class="fas fa-star"></i>

            <?= $product['rating'] ?> / 5

        </div>

        <div class="shop-product-price">

            <strong>
                <?= formatProductPrice($product['price']) ?>
            </strong>

            <del>
                <?= formatProductPrice($product['old_price']) ?>
            </del>

        </div>

        <?php if ($product['stock'] > 0): ?>

            <span class="shop-stock in-stock">
                <i class="fas fa-circle-check"></i>
                In Stock
            </span>

        <?php else: ?>

            <span class="shop-stock out-of-stock">
                <i class="fas fa-circle-xmark"></i>
                Out of Stock
            </span>

        <?php endif; ?>

        <button
            type="button"
            class="shop-add-cart"
            data-id="<?= $product['id'] ?>"
            data-name="<?= htmlspecialchars($product['name']) ?>"
            data-price="<?= $product['price'] ?>"
            data-image="<?= htmlspecialchars($product['image']) ?>"
            <?= $product['stock'] <= 0 ? 'disabled' : '' ?>
        >

            <i class="fas fa-shopping-cart"></i>

            <?= $product['stock'] > 0
                ? 'ADD TO CART'
                : 'OUT OF STOCK' ?>

        </button>

        <a class="shop-view-product"
           href="product.php?id=<?= $product['id'] ?>">

            VIEW PRODUCT

            <i class="fas fa-arrow-right"></i>

        </a>

    </div>

</div>
