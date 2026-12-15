
<?php

require_once __DIR__ . '/includes/admin-auth.php';

$error = '';
$success = $_SESSION['product_success'] ?? '';

unset($_SESSION['product_success']);

// Retrieve categories

$categories = $pdo->query("
    SELECT id, name
    FROM categories
    ORDER BY name
")->fetchAll();

// Add or update a product

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {

        http_response_code(403);
        exit('Invalid security token.');

    }

    $action = $_POST['action'] ?? '';

    $id = filter_var(
        $_POST['product_id'] ?? 0,
        FILTER_VALIDATE_INT
    );

    $name = trim($_POST['name'] ?? '');
    $brand = trim($_POST['brand'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $image = trim($_POST['image'] ?? '');

    $categoryId = filter_var(
        $_POST['category_id'] ?? '',
        FILTER_VALIDATE_INT
    );

    $price = filter_var(
        $_POST['price'] ?? '',
        FILTER_VALIDATE_FLOAT
    );

    $oldPrice = trim($_POST['old_price'] ?? '');

    $oldPrice = $oldPrice === ''
        ? null
        : filter_var($oldPrice, FILTER_VALIDATE_FLOAT);

    $stock = filter_var(
        $_POST['stock'] ?? '',
        FILTER_VALIDATE_INT
    );

    $categoryIds = array_column($categories, 'id');

    // Validate product information

    if (!in_array($action, ['add', 'edit'], true)) {

        $error = 'Invalid action.';

    } elseif ($name === '' || strlen($name) > 150) {

        $error = 'Enter a valid product name.';

    } elseif (strlen($brand) > 100 ||
              strlen($description) > 10000) {

        $error = 'Product information is too long.';

    } elseif (!$categoryId ||
              !in_array($categoryId, $categoryIds)) {

        $error = 'Select a valid category.';

    } elseif ($price === false ||
              $price <= 0 ||
              $price > 9999999999.99) {

        $error = 'Enter a valid product price.';

    } elseif ($oldPrice !== null &&
              ($oldPrice === false ||
               $oldPrice < $price ||
               $oldPrice > 9999999999.99)) {

        $error = 'Old price cannot be lower than the current price.';

    } elseif ($stock === false ||
              $stock < 0 ||
              $stock > 1000000) {

        $error = 'Enter a valid stock quantity.';

    } elseif (
        !preg_match(
            '~^assets/images/products/[a-zA-Z0-9_-]+\.(jpg|jpeg|png|webp)$~i',
            $image
        ) ||
        !is_file(__DIR__ . '/../' . $image)
    ) {

        $error = 'Enter a valid existing product image path.';

    } elseif ($action === 'edit' && (!$id || $id < 1)) {

        $error = 'Invalid product ID.';

    } else {

        try {

            if ($action === 'add') {

                $statement = $pdo->prepare("
                    INSERT INTO products (
                        category_id,
                        name,
                        brand,
                        description,
                        price,
                        old_price,
                        stock,
                        image,
                        rating,
                        specifications
                    )
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, 0, ?)
                ");

                $statement->execute([
                    $categoryId,
                    $name,
                    $brand,
                    $description,
                    $price,
                    $oldPrice,
                    $stock,
                    $image,
                    '{}'
                ]);

                $_SESSION['product_success'] =
                    'Product added successfully.';

            } else {

                $statement = $pdo->prepare("
                    UPDATE products
                    SET category_id = ?,
                        name = ?,
                        brand = ?,
                        description = ?,
                        price = ?,
                        old_price = ?,
                        stock = ?,
                        image = ?
                    WHERE id = ?
                ");

                $statement->execute([
                    $categoryId,
                    $name,
                    $brand,
                    $description,
                    $price,
                    $oldPrice,
                    $stock,
                    $image,
                    $id
                ]);

                $_SESSION['product_success'] =
                    'Product information saved.';

            }

            header('Location: products.php');
            exit;

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $error = 'Unable to save product information.';

        }

    }

}

// Retrieve products

$products = $pdo->query("
    SELECT products.*,
           categories.name AS category
    FROM products
    INNER JOIN categories
        ON products.category_id = categories.id
    ORDER BY products.id DESC
")->fetchAll();

// Inventory statistics

$totalProducts = count($products);

$totalStock = 0;
$lowStock = 0;
$outOfStock = 0;

foreach ($products as $product) {

    $stock = (int) $product['stock'];

    $totalStock += $stock;

    if ($stock === 0) {

        $outOfStock++;

    } elseif ($stock <= 5) {

        $lowStock++;

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Product Management | TorqueX Admin</title>

    <link rel="stylesheet" href="../css/admin.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Rajdhani:wght@400;500;600;700&display=swap">

</head>

<body class="admin-body">

<?php include __DIR__ . '/includes/sidebar.php'; ?>

<main class="admin-main">

    <header class="admin-topbar">

        <div class="admin-topbar-left">

            <button type="button"
                    id="admin-menu-toggle"
                    aria-label="Toggle navigation"
                    aria-controls="admin-sidebar"
                    aria-expanded="false">

                <i class="fa-solid fa-bars"></i>

            </button>

            <div>

                <h2>Product Management</h2>

                <span>Store Management / Products</span>

            </div>

        </div>

        <div class="admin-topbar-right">

            <span id="admin-clock"></span>

            <a href="../shop.php">View Shop</a>

        </div>

    </header>

    <div class="admin-content">

        <section class="admin-welcome">

            <div>

                <span>INVENTORY CONTROL</span>

                <h1>Product Management</h1>

                <p>
                    Manage your catalogue, product prices
                    and available inventory.
                </p>

            </div>

            <i class="fa-solid fa-boxes-stacked"></i>

        </section>

        <!-- Inventory Statistics -->

        <section class="admin-stats-grid">

            <?php

            $inventoryStats = [
                ['Total Products', $totalProducts],
                ['Inventory Units', $totalStock],
                ['Low Stock', $lowStock],
                ['Out of Stock', $outOfStock]
            ];

            foreach ($inventoryStats as $stat):

            ?>

                <article class="admin-stat-card">

                    <div class="admin-stat-top">

                        <span><?= escapeHtml($stat[0]) ?></span>

                    </div>

                    <strong><?= $stat[1] ?></strong>

                </article>

            <?php endforeach; ?>

        </section>

        <?php if ($success): ?>

            <div class="admin-alert success" role="status">

                <?= escapeHtml($success) ?>

            </div>

        <?php endif; ?>

        <?php if ($error): ?>

            <div class="admin-alert error" role="alert">

                <?= escapeHtml($error) ?>

            </div>

        <?php endif; ?>

        <!-- Product Catalogue -->

        <section class="admin-panel">

            <div class="admin-panel-heading">

                <div>

                    <h2>Product Catalogue</h2>

                    <p id="admin-product-count">

                        <?= $totalProducts ?> products

                    </p>

                </div>

                <button type="button"
                        class="admin-primary-btn"
                        id="add-product-btn">

                    <i class="fa-solid fa-plus"></i>
                    Add Product

                </button>

            </div>

            <!-- Search and Filters -->

            <div class="admin-product-filters">

                <input type="search"
                       id="admin-product-search"
                       aria-label="Search products"
                       placeholder="Search product or brand...">

                <select id="admin-category-filter"
                        aria-label="Filter by category">

                    <option value="">All Categories</option>

                    <?php foreach ($categories as $category): ?>

                        <option value="<?= $category['id'] ?>">

                            <?= escapeHtml($category['name']) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

                <select id="admin-stock-filter"
                        aria-label="Filter by stock">

                    <option value="">All Stock Levels</option>
                    <option value="available">In Stock</option>
                    <option value="low">Low Stock</option>
                    <option value="out">Out of Stock</option>

                </select>

            </div>

            <div class="admin-table-wrapper">

                <table class="admin-table">

                    <thead>

                        <tr>

                            <th>ID</th>
                            <th>Product</th>
                            <th>Category</th>
                            <th>Brand</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Status</th>
                            <th>Action</th>

                        </tr>

                    </thead>

                    <tbody id="admin-product-table">

                        <?php foreach ($products as $product): ?>

                            <tr class="admin-product-row"
                                data-name="<?= escapeHtml($product['name']) ?>"
                                data-brand="<?= escapeHtml($product['brand']) ?>"
                                data-category="<?= $product['category_id'] ?>"
                                data-stock="<?= $product['stock'] ?>">

                                <td>#<?= $product['id'] ?></td>

                                <td>

                                    <div class="admin-product-cell">

                                        <img src="../<?= escapeHtml($product['image']) ?>"
                                             alt=""
                                             loading="lazy">

                                        <strong>

                                            <?= escapeHtml($product['name']) ?>

                                        </strong>

                                    </div>

                                </td>

                                <td>

                                    <?= escapeHtml($product['category']) ?>

                                </td>

                                <td>

                                    <?= escapeHtml($product['brand']) ?>

                                </td>

                                <td>

                                    Rs. <?= number_format($product['price'], 2) ?>

                                </td>

                                <td>

                                    <?= (int) $product['stock'] ?>

                                </td>

                                <td>

                                    <?php if ($product['stock'] == 0): ?>

                                        <span class="admin-status status-cancelled">

                                            Out of Stock

                                        </span>

                                    <?php elseif ($product['stock'] <= 5): ?>

                                        <span class="admin-status status-pending">

                                            Low Stock

                                        </span>

                                    <?php else: ?>

                                        <span class="admin-status status-delivered">

                                            In Stock

                                        </span>

                                    <?php endif; ?>

                                </td>

                                <td>

                                    <button type="button"
                                            class="admin-edit-btn"
                                            data-id="<?= $product['id'] ?>">

                                        <i class="fa-solid fa-pen"></i>
                                        Edit

                                    </button>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

                <p id="admin-products-empty"
                   class="admin-empty-message"
                   hidden>

                    No matching products found.

                </p>

            </div>

        </section>

        <footer class="admin-footer">

            &copy; <?= date('Y') ?> TorqueX Administration

        </footer>

    </div>

</main>

<!-- Add / Edit Product Modal -->

<dialog id="product-modal" class="admin-modal">

    <div class="admin-modal-heading">

        <h2 id="product-modal-title">Add Product</h2>

        <button type="button"
                id="close-product-modal"
                aria-label="Close">

            <i class="fa-solid fa-xmark"></i>

        </button>

    </div>

    <form method="POST" id="admin-product-form">

        <input type="hidden"
               name="csrf_token"
               value="<?= escapeHtml(csrfToken()) ?>">

        <input type="hidden"
               name="action"
               id="product-action"
               value="add">

        <input type="hidden"
               name="product_id"
               id="product-id">

        <div class="admin-form-grid">

            <div class="admin-form-field">

                <label for="product-name">Product Name</label>

                <input type="text"
                       name="name"
                       id="product-name"
                       maxlength="150"
                       required>

            </div>

            <div class="admin-form-field">

                <label for="product-brand">Brand</label>

                <input type="text"
                       name="brand"
                       id="product-brand"
                       maxlength="100">

            </div>

            <div class="admin-form-field">

                <label for="product-category">Category</label>

                <select name="category_id"
                        id="product-category"
                        required>

                    <option value="">Select Category</option>

                    <?php foreach ($categories as $category): ?>

                        <option value="<?= $category['id'] ?>">

                            <?= escapeHtml($category['name']) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="admin-form-field">

                <label for="product-stock">Stock Quantity</label>

                <input type="number"
                       name="stock"
                       id="product-stock"
                       min="0"
                       max="1000000"
                       required>

            </div>

            <div class="admin-form-field">

                <label for="product-price">Selling Price (Rs.)</label>

                <input type="number"
                       name="price"
                       id="product-price"
                       min="0.01"
                       step="0.01"
                       required>

            </div>

            <div class="admin-form-field">

                <label for="product-old-price">Original Price (Rs.)</label>

                <input type="number"
                       name="old_price"
                       id="product-old-price"
                       min="0"
                       step="0.01">

            </div>

            <div class="admin-form-field full-width">

                <label for="product-image">Product Image Path</label>

                <input type="text"
                       name="image"
                       id="product-image"
                       placeholder="assets/images/products/example.jpg"
                       maxlength="255"
                       required>

            </div>

            <div class="admin-form-field full-width">

                <label for="product-description">Description</label>

                <textarea name="description"
                          id="product-description"
                          rows="4"
                          maxlength="10000"></textarea>

            </div>

        </div>

        <div class="admin-modal-actions">

            <button type="button"
                    class="admin-secondary-btn"
                    id="cancel-product-modal">

                Cancel

            </button>

            <button type="submit" class="admin-primary-btn">

                <i class="fa-solid fa-floppy-disk"></i>
                Save Product

            </button>

        </div>

    </form>

</dialog>

<script type="application/json" id="admin-products-data">
<?= json_encode(
    $products,
    JSON_HEX_TAG |
    JSON_HEX_AMP |
    JSON_HEX_APOS |
    JSON_HEX_QUOT
) ?>
</script>

<script src="../js/admin.js"></script>
<script src="../js/admin-products.js"></script>

</body>
</html>
