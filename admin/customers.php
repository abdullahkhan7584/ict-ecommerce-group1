
<?php

require_once __DIR__ . '/includes/admin-auth.php';

// Retrieve registered customers and purchase statistics

$customers = $pdo->query("
    SELECT
        u.id,
        u.first_name,
        u.last_name,
        u.email,
        u.phone,
        u.created_at,
        COUNT(o.id) AS total_orders,
        COALESCE(SUM(
            CASE
                WHEN o.status = 'Delivered'
                THEN o.total
                ELSE 0
            END
        ), 0) AS total_spent
    FROM users u
    LEFT JOIN orders o ON u.id = o.user_id
    WHERE u.role = 'customer'
    GROUP BY u.id, u.first_name, u.last_name,
             u.email, u.phone, u.created_at
    ORDER BY u.created_at DESC
")->fetchAll();

// Customer statistics

$totalCustomers = count($customers);
$purchasingCustomers = 0;
$totalSpending = 0;

foreach ($customers as $customer) {

    if ($customer['total_orders'] > 0) {
        $purchasingCustomers++;
    }

    $totalSpending += (float) $customer['total_spent'];

}

$newCustomers = (int) $pdo->query("
    SELECT COUNT(*)
    FROM users
    WHERE role = 'customer'
    AND created_at >= NOW() - INTERVAL 30 DAY
")->fetchColumn();

// Retrieve customer purchase history

$orders = $pdo->query("
    SELECT o.id, o.user_id, o.order_reference,
           o.total, o.status, o.created_at
    FROM orders o
    INNER JOIN users u ON o.user_id = u.id
    WHERE u.role = 'customer'
    ORDER BY o.created_at DESC
")->fetchAll();

$ordersByCustomer = [];

foreach ($orders as $order) {

    $ordersByCustomer[$order['user_id']][] = $order;

}

foreach ($customers as &$customer) {

    $customer['orders'] =
        $ordersByCustomer[$customer['id']] ?? [];

}

unset($customer);

$stats = [
    ['Total Customers', $totalCustomers, 'fa-users'],
    ['New Customers (30 Days)', $newCustomers, 'fa-user-plus'],
    ['Customers With Orders', $purchasingCustomers, 'fa-cart-shopping'],
    ['Total Customer Spending',
     'Rs. ' . number_format($totalSpending, 2),
     'fa-wallet']
];

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Customer Management | TorqueX Admin</title>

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

                <h2>Customer Management</h2>

                <span>Store Management / Customers</span>

            </div>

        </div>

        <div class="admin-topbar-right">

            <span id="admin-clock"></span>

            <a href="../index.php">View Store</a>

        </div>

    </header>

    <div class="admin-content">

        <section class="admin-welcome">

            <div>

                <span>CUSTOMER RELATIONSHIP CENTER</span>

                <h1>Customer Management</h1>

                <p>
                    Monitor registered customers, purchase
                    history and customer activity.
                </p>

            </div>

            <i class="fa-solid fa-users"></i>

        </section>

        <!-- Customer Statistics -->

        <section class="admin-stats-grid">

            <?php foreach ($stats as $stat): ?>

                <article class="admin-stat-card">

                    <div class="admin-stat-top">

                        <span>
                            <?= escapeHtml($stat[0]) ?>
                        </span>

                        <div class="admin-stat-icon red">

                            <i class="fa-solid <?= escapeHtml($stat[2]) ?>"></i>

                        </div>

                    </div>

                    <strong>
                        <?= escapeHtml((string) $stat[1]) ?>
                    </strong>

                </article>

            <?php endforeach; ?>

        </section>

        <!-- Customer Directory -->

        <section class="admin-panel">

            <div class="admin-panel-heading">

                <div>

                    <h2>Registered Customers</h2>

                    <p id="customer-count">
                        <?= $totalCustomers ?> customers
                    </p>

                </div>

            </div>

            <div class="admin-customer-filters">

                <input type="search"
                       id="customer-search"
                       aria-label="Search customers"
                       placeholder="Search name, email or phone...">

                <select id="customer-filter"
                        aria-label="Filter customers">

                    <option value="">All Customers</option>

                    <option value="purchased">
                        Customers With Orders
                    </option>

                    <option value="new">
                        No Orders Yet
                    </option>

                </select>

            </div>

            <div class="admin-table-wrapper">

                <table class="admin-table">

                    <thead>

                        <tr>

                            <th>ID</th>
                            <th>Customer</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Registered</th>
                            <th>Orders</th>
                            <th>Total Spent</th>
                            <th>Action</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach ($customers as $customer): ?>

                            <tr class="admin-customer-row"
                                data-name="<?= escapeHtml($customer['first_name'] . ' ' . $customer['last_name']) ?>"
                                data-email="<?= escapeHtml($customer['email']) ?>"
                                data-phone="<?= escapeHtml($customer['phone'] ?? '') ?>"
                                data-orders="<?= (int) $customer['total_orders'] ?>">

                                <td>
                                    #<?= (int) $customer['id'] ?>
                                </td>

                                <td>

                                    <div class="admin-customer-cell">

                                        <div class="customer-avatar">

                                            <?= escapeHtml(strtoupper(substr($customer['first_name'], 0, 1))) ?>

                                        </div>

                                        <strong>

                                            <?= escapeHtml(
                                                $customer['first_name'] . ' ' .
                                                $customer['last_name']
                                            ) ?>

                                        </strong>

                                    </div>

                                </td>

                                <td>
                                    <?= escapeHtml($customer['email']) ?>
                                </td>

                                <td>
                                    <?= escapeHtml($customer['phone'] ?? 'Not provided') ?>
                                </td>

                                <td>

                                    <?= date(
                                        'd M Y',
                                        strtotime($customer['created_at'])
                                    ) ?>

                                </td>

                                <td>
                                    <?= (int) $customer['total_orders'] ?>
                                </td>

                                <td>

                                    Rs. <?= number_format(
                                        $customer['total_spent'], 2
                                    ) ?>

                                </td>

                                <td>

                                    <button type="button"
                                            class="admin-edit-btn view-customer-btn"
                                            data-id="<?= (int) $customer['id'] ?>">

                                        <i class="fa-solid fa-eye"></i>
                                        View

                                    </button>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

                <p id="customers-empty"
                   class="admin-empty-message"
                   hidden>

                    No matching customers found.

                </p>

            </div>

        </section>

        <footer class="admin-footer">

            &copy; <?= date('Y') ?> TorqueX Administration

        </footer>

    </div>

</main>

<!-- Customer Details Modal -->

<dialog id="customer-modal" class="admin-modal customer-modal">

    <div class="admin-modal-heading">

        <h2>Customer Profile</h2>

        <button type="button"
                id="close-customer-modal"
                aria-label="Close">

            <i class="fa-solid fa-xmark"></i>

        </button>

    </div>

    <div class="customer-profile-header">

        <div class="customer-large-avatar">

            <i class="fa-solid fa-user"></i>

        </div>

        <div>

            <h2 id="detail-customer-name"></h2>

            <p id="detail-customer-email"></p>

        </div>

    </div>

    <div class="admin-order-details-grid">

        <section class="admin-order-detail-box">

            <h3>Account Information</h3>

            <p id="detail-customer-id"></p>

            <p id="detail-customer-phone"></p>

            <p id="detail-customer-registration"></p>

        </section>

        <section class="admin-order-detail-box">

            <h3>Purchase Statistics</h3>

            <p id="detail-customer-orders"></p>

            <p id="detail-customer-spending"></p>

        </section>

    </div>

    <h3>Purchase History</h3>

    <div class="admin-table-wrapper">

        <table class="admin-table">

            <thead>

                <tr>

                    <th>Order Reference</th>
                    <th>Date</th>
                    <th>Amount</th>
                    <th>Status</th>

                </tr>

            </thead>

            <tbody id="customer-order-history"></tbody>

        </table>

    </div>

    <div class="admin-modal-actions">

        <a href="orders.php" class="admin-primary-btn">

            Manage Orders

        </a>

        <button type="button"
                id="customer-modal-cancel"
                class="admin-secondary-btn">

            Close

        </button>

    </div>

</dialog>

<script type="application/json" id="admin-customers-data">
<?= json_encode(
    $customers,
    JSON_HEX_TAG |
    JSON_HEX_AMP |
    JSON_HEX_APOS |
    JSON_HEX_QUOT
) ?>
</script>

<script src="../js/admin.js"></script>
<script src="../js/admin-customers.js"></script>

</body>
</html>
