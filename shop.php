
<?php

require_once __DIR__ . '/includes/product-data.php';

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Performance Shop | TorqueX</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="css/shop.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/header.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Rajdhani:wght@400;500;600;700&display=swap">

</head>

<body>

    <?php include __DIR__ . '/includes/header.php'; ?>

    <main class="shop-page">

        <!-- Shop Hero -->

        <section class="shop-hero">

            <div class="shop-breadcrumb">

                <a href="index.php">Home</a>

                <i class="fas fa-angle-right"></i>

                <span>Shop</span>

            </div>

            <span class="shop-label">
                TORQUEX AUTOMOTIVE COLLECTION
            </span>

            <h1>
                PERFORMANCE <span>SHOP</span>
            </h1>

            <p>
                Discover premium automotive parts,
                performance upgrades and accessories.
            </p>

        </section>


        <!-- Main Shop Layout -->

        <section class="shop-layout">

            <!-- Filter Sidebar -->

            <aside class="shop-sidebar">

                <h2>
                    <i class="fas fa-sliders"></i>
                    FILTER PRODUCTS
                </h2>

                <div class="shop-filter-group">

                    <h3>Search Products</h3>

                    <input type="search"
                           id="shop-search"
                           placeholder="Search parts...">

                </div>


                <div class="shop-filter-group">

                    <h3>Categories</h3>

                    <label>

                        <input type="radio"
                               name="category"
                               value="all"
                               checked>

                        All Categories

                    </label>

                    <?php foreach ($productCategories as $category): ?>

                        <label>

                            <input
                                type="radio"
                                name="category"
                                value="<?= htmlspecialchars($category) ?>"
                            >

                            <?= htmlspecialchars($category) ?>

                            <span class="filter-count">
                                <?= count(getProductsByCategory($category)) ?>
                            </span>

                        </label>

                    <?php endforeach; ?>

                </div>


                <div class="shop-filter-group">

                    <h3>Price Range</h3>

                    <label for="min-price">Minimum Price</label>

                    <input type="number"
                           id="min-price"
                           min="0"
                           value="0">

                    <label for="max-price">Maximum Price</label>

                    <input type="number"
                           id="max-price"
                           min="0"
                           value="100000">

                </div>


                <div class="shop-filter-group">

                    <h3>Brands</h3>

                    <?php foreach (getProductBrands() as $brand): ?>

                        <label>

                            <input
                                type="checkbox"
                                name="brand"
                                value="<?= htmlspecialchars($brand) ?>"
                            >

                            <?= htmlspecialchars($brand) ?>

                        </label>

                    <?php endforeach; ?>

                </div>


                <div class="shop-filter-group">

                    <h3>Availability</h3>

                    <label>

                        <input type="checkbox" id="in-stock-only">

                        In Stock Only

                    </label>

                </div>

                <button type="button" id="reset-filters">
                    RESET FILTERS
                </button>

            </aside>


            <!-- Product Collection -->

            <div class="shop-collection">

                <div class="shop-toolbar">

                    <p id="product-count">

                        Showing <?= count($products) ?> Products

                    </p>

                    <select id="shop-sort">

                        <option value="default">
                            Default Sorting
                        </option>

                        <option value="price-low">
                            Price: Low to High
                        </option>

                        <option value="price-high">
                            Price: High to Low
                        </option>

                        <option value="rating">
                            Highest Rated
                        </option>

                        <option value="name">
                            Name: A to Z
                        </option>

                    </select>

                </div>


                <div class="shop-products-grid"
                     id="shop-products-grid">

                    <?php foreach ($products as $product): ?>

                        <?php include __DIR__ . '/includes/product-card.php'; ?>

                    <?php endforeach; ?>

                </div>
                <!-- No Products Found -->

            <div class="shop-empty-state"
                id="shop-empty-state"
                hidden>

                <i class="fas fa-magnifying-glass"></i>

                <h2>No Products Found</h2>

                <p>Try changing your search or selected filters.</p>

                <button type="button" id="clear-empty-filters">
                    CLEAR FILTERS
                </button>

            </div>

<!-- Pagination -->

<div class="shop-pagination"
     id="shop-pagination">
</div>
            </div>

        </section>

    </main>

    <?php include __DIR__ . '/includes/footer.php'; ?>

    <script src="js/main.js"></script>
    <script src="js/products.js"></script>
    <script src="js/shop.js"></script>
    <script src="js/footer.js"></script>
    <script src="js/header.js"></script>

</body>

</html>
