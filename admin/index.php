
<?php

require_once __DIR__ . '/includes/admin-auth.php';

// Store statistics

$totalProducts = (int) $pdo->query("
    SELECT COUNT(*) FROM products
")->fetchColumn();

$totalCustomers = (int) $pdo->query("
    SELECT COUNT(*) FROM users
    WHERE role = 'customer'
")->fetchColumn();

$totalOrders = (int) $pdo->query("
    SELECT COUNT(*) FROM orders
")->fetchColumn();

$totalRevenue = (float) $pdo->query("
    SELECT COALESCE(SUM(total), 0)
    FROM orders
    WHERE status = 'Delivered'
")->fetchColumn();

$pendingOrders = (int) $pdo->query("
    SELECT COUNT(*) FROM orders
    WHERE status = 'Pending'
")->fetchColumn();

$lowStockCount = (int) $pdo->query("
    SELECT COUNT(*) FROM products
    WHERE stock BETWEEN 1 AND 5
")->fetchColumn();

$outOfStockCount = (int) $pdo->query("
    SELECT COUNT(*) FROM products
    WHERE stock = 0
")->fetchColumn();

$totalInventory = (int) $pdo->query("
    SELECT COALESCE(SUM(stock), 0)
    FROM products
")->fetchColumn();

// Recent orders

$recentOrders = $pdo->query("
    SELECT order_reference,
           first_name,
           last_name,
           total,
           status,
           created_at
    FROM orders
    ORDER BY created_at DESC, id DESC
    LIMIT 8
")->fetchAll();

// Inventory alerts

$lowStockProducts = $pdo->query("
    SELECT id, name, brand, stock, image
    FROM products
    WHERE stock <= 5
    ORDER BY stock ASC, name ASC
    LIMIT 8
")->fetchAll();

// Revenue for the last seven days

$dailyRevenue = $pdo->query("
    SELECT DATE(created_at) AS sale_date,
           SUM(total) AS revenue
    FROM orders
    WHERE status = 'Delivered'
      AND created_at >= CURDATE() - INTERVAL 6 DAY
      AND created_at < CURDATE() + INTERVAL 1 DAY
    GROUP BY DATE(created_at)
    ORDER BY sale_date
")->fetchAll();

$revenueMap = [];

foreach ($dailyRevenue as $row) {

    $revenueMap[$row['sale_date']] =
        (float) $row['revenue'];

}

$chartLabels = [];
$chartValues = [];

for ($i = 6; $i >= 0; $i--) {

    $date = date('Y-m-d', strtotime("-$i days"));

    $chartLabels[] = date('D, d M', strtotime($date));

    $chartValues[] = $revenueMap[$date] ?? 0;

}

// Order status distribution

$orderStatuses = [

    'Pending' => 0,
    'Confirmed' => 0,
    'Processing' => 0,
    'Shipped' => 0,
    'Delivered' => 0,
    'Cancelled' => 0

];

$statusRows = $pdo->query("
    SELECT status, COUNT(*) AS total
    FROM orders
    GROUP BY status
")->fetchAll();

foreach ($statusRows as $row) {

    $orderStatuses[$row['status']] =
        (int) $row['total'];

}

$stats = [

    ['Total Revenue', 'Rs. ' . number_format($totalRevenue, 2),
     'fa-wallet', 'Delivered orders', 'green'],

    ['Total Orders', $totalOrders,
     'fa-cart-shopping', $pendingOrders . ' pending', 'red'],

    ['Total Products', $totalProducts,
     'fa-boxes-stacked', $totalInventory . ' units in stock', 'blue'],

    ['Total Customers', $totalCustomers,
     'fa-users', 'Registered customers', 'purple']

];

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard | TorqueX</title>

    <link rel="stylesheet" href="../css/admin.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Rajdhani:wght@400;500;600;700&display=swap">

</head>

<body class="admin-body">

<?php include __DIR__ . '/includes/sidebar.php'; ?>

<main class="admin-main">

    <!-- Top Navigation -->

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

                <h2>Dashboard</h2>

                <span>Store Management / Overview</span>

            </div>

        </div>

        <div class="admin-topbar-right">

            <span id="admin-clock"></span>

            <a href="../index.php">

                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                View Store

            </a>

        </div>

    </header>

    <div class="admin-content">

        <!-- Welcome Banner -->

        <section class="admin-welcome">

            <div>

                <span>TORQUEX CONTROL CENTER</span>

                <h1>

                    Welcome back,
                    <?= escapeHtml($adminUser['first_name']) ?>

                </h1>

                <p>
                    Monitor your store performance, inventory
                    and customer activity.
                </p>

            </div>

            <i class="fa-solid fa-gauge-high"></i>

        </section>

        <!-- Statistics -->

        <section class="admin-stats-grid">

            <?php foreach ($stats as $stat): ?>

                <article class="admin-stat-card">

                    <div class="admin-stat-top">

                        <span><?= escapeHtml($stat[0]) ?></span>

                        <div class="admin-stat-icon <?= escapeHtml($stat[4]) ?>">

                            <i class="fa-solid <?= escapeHtml($stat[2]) ?>"></i>

                        </div>

                    </div>

                    <strong><?= escapeHtml($stat[1]) ?></strong>

                    <small><?= escapeHtml($stat[3]) ?></small>

                </article>

            <?php endforeach; ?>

        </section>

        <!-- Charts -->

        <section class="admin-charts-grid">

            <article class="admin-panel">

                <div class="admin-panel-heading">

                    <div>

                        <h2>Revenue Overview</h2>

                        <p>Delivered orders · Last 7 days</p>

                    </div>

                    <i class="fa-solid fa-chart-line"></i>

                </div>

                <div class="admin-chart-container">

                    <canvas id="revenue-chart"></canvas>

                </div>

            </article>

            <article class="admin-panel">

                <div class="admin-panel-heading">

                    <div>

                        <h2>Order Distribution</h2>

                        <p>Orders by current status</p>

                    </div>

                    <i class="fa-solid fa-chart-pie"></i>

                </div>

                <div class="admin-chart-container">

                    <canvas id="orders-chart"></canvas>

                </div>

            </article>

        </section>

        <!-- Inventory Summary -->

        <section class="admin-inventory-grid">

            <div class="inventory-summary">

                <i class="fa-solid fa-boxes-stacked"></i>

                <div>

                    <span>Total Inventory</span>

                    <strong><?= $totalInventory ?> Units</strong>

                </div>

            </div>

            <div class="inventory-summary warning">

                <i class="fa-solid fa-triangle-exclamation"></i>

                <div>

                    <span>Low Stock Products</span>

                    <strong><?= $lowStockCount ?></strong>

                </div>

            </div>

            <div class="inventory-summary danger">

                <i class="fa-solid fa-circle-exclamation"></i>

                <div>

                    <span>Out of Stock</span>

                    <strong><?= $outOfStockCount ?></strong>

                </div>

            </div>

        </section>

        <!-- Recent Orders -->

        <section class="admin-panel admin-table-panel">

            <div class="admin-panel-heading">

                <div>

                    <h2>Recent Orders</h2>

                    <p>Latest customer transactions</p>

                </div>

                <a href="orders.php" class="admin-view-link">

                    View All Orders

                    <i class="fa-solid fa-arrow-right"></i>

                </a>

            </div>

            <div class="admin-table-wrapper">

                <table class="admin-table">

                    <thead>

                        <tr>

                            <th>Order Reference</th>
                            <th>Customer</th>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Status</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php if (empty($recentOrders)): ?>

                            <tr>

                                <td colspan="5" class="admin-empty">

                                    No orders have been placed yet.

                                </td>

                            </tr>

                        <?php endif; ?>

                        <?php foreach ($recentOrders as $order): ?>

                            <tr>

                                <td class="order-reference">

                                    <?= escapeHtml($order['order_reference']) ?>

                                </td>

                                <td>

                                    <?= escapeHtml(
                                        $order['first_name'] . ' ' .
                                        $order['last_name']
                                    ) ?>

                                </td>

                                <td>

                                    <?= date(
                                        'd M Y',
                                        strtotime($order['created_at'])
                                    ) ?>

                                </td>

                                <td>

                                    Rs. <?= number_format($order['total'], 2) ?>

                                </td>

                                <td>

                                    <span class="admin-status status-<?= escapeHtml(strtolower($order['status'])) ?>">

                                        <?= escapeHtml($order['status']) ?>

                                    </span>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        </section>

        <!-- Low Stock Alerts -->

        <section class="admin-panel admin-table-panel">

            <div class="admin-panel-heading">

                <div>

                    <h2>Inventory Alerts</h2>

                    <p>Products requiring stock attention</p>

                </div>

                <a href="products.php" class="admin-view-link">

                    Manage Inventory

                    <i class="fa-solid fa-arrow-right"></i>

                </a>

            </div>

            <div class="admin-table-wrapper">

                <table class="admin-table">

                    <thead>

                        <tr>

                            <th>Product</th>
                            <th>Brand</th>
                            <th>Remaining Stock</th>
                            <th>Status</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php if (empty($lowStockProducts)): ?>

                            <tr>

                                <td colspan="4" class="admin-empty">

                                    All products have sufficient stock.

                                </td>

                            </tr>

                        <?php endif; ?>

                        <?php foreach ($lowStockProducts as $product): ?>

                            <tr>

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

                                    <?= escapeHtml($product['brand']) ?>

                                </td>

                                <td>

                                    <?= (int) $product['stock'] ?> Units

                                </td>

                                <td>

                                    <?php if ($product['stock'] == 0): ?>

                                        <span class="admin-status status-cancelled">

                                            Out of Stock

                                        </span>

                                    <?php else: ?>

                                        <span class="admin-status status-pending">

                                            Low Stock

                                        </span>

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        </section>

        <footer class="admin-footer">

            &copy; <?= date('Y') ?> TorqueX |
            Store Administration System

        </footer>

    </div>

</main>

<script type="application/json" id="admin-chart-data">
<?= json_encode([
    'revenueLabels' => $chartLabels,
    'revenueValues' => $chartValues,
    'statusLabels' => array_keys($orderStatuses),
    'statusValues' => array_values($orderStatuses)
], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>
</script>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

<script src="../js/admin.js"></script>

</body>
</html>
