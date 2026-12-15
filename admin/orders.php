
<?php

require_once __DIR__ . '/includes/admin-auth.php';

$error = '';
$success = $_SESSION['order_success'] ?? '';

unset($_SESSION['order_success']);

$statuses = [
    'Pending',
    'Confirmed',
    'Processing',
    'Shipped',
    'Delivered',
    'Cancelled'
];

// Allowed order status transitions

$transitions = [
    'Pending' => ['Confirmed', 'Cancelled'],
    'Confirmed' => ['Processing', 'Cancelled'],
    'Processing' => ['Shipped', 'Cancelled'],
    'Shipped' => ['Delivered'],
    'Delivered' => [],
    'Cancelled' => []
];

// Update order status

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        http_response_code(403);
        exit('Invalid security token.');
    }

    $orderId = filter_var(
        $_POST['order_id'] ?? '',
        FILTER_VALIDATE_INT
    );

    $newStatus = $_POST['status'] ?? '';

    if (!$orderId || $orderId < 1 ||
        !in_array($newStatus, $statuses, true)) {

        $error = 'Invalid order or status.';

    } else {

        try {

            $pdo->beginTransaction();

            // Lock the selected order

            $query = $pdo->prepare("
                SELECT id, status
                FROM orders
                WHERE id = ?
                FOR UPDATE
            ");

            $query->execute([$orderId]);

            $order = $query->fetch();

            if (!$order) {
                throw new DomainException('Order not found.');
            }

            $oldStatus = $order['status'];

            if ($oldStatus === $newStatus) {
                throw new DomainException(
                    'Order already has this status.'
                );
            }

            if (!in_array(
                $newStatus,
                $transitions[$oldStatus] ?? [],
                true
            )) {

                throw new DomainException(
                    'This status change is not allowed.'
                );

            }

            // Restore stock when cancelling an order

            if ($newStatus === 'Cancelled') {

                $itemsQuery = $pdo->prepare("
                    SELECT product_id,
                           SUM(quantity) AS quantity
                    FROM order_items
                    WHERE order_id = ?
                    GROUP BY product_id
                    ORDER BY product_id
                ");

                $itemsQuery->execute([$orderId]);

                $items = $itemsQuery->fetchAll();

                if (empty($items)) {
                    throw new DomainException(
                        'Order contains no items.'
                    );
                }

                $restoreStock = $pdo->prepare("
                    UPDATE products
                    SET stock = stock + ?
                    WHERE id = ?
                ");

                foreach ($items as $item) {

                    $restoreStock->execute([
                        $item['quantity'],
                        $item['product_id']
                    ]);

                    if ($restoreStock->rowCount() !== 1) {

                        throw new DomainException(
                            'Unable to restore product stock.'
                        );

                    }

                }

            }

            // Save new status

            $update = $pdo->prepare("
                UPDATE orders
                SET status = ?
                WHERE id = ?
            ");

            $update->execute([
                $newStatus,
                $orderId
            ]);

            $pdo->commit();

            $_SESSION['order_success'] =
                'Order status updated to ' . $newStatus . '.';

            if ($newStatus === 'Cancelled') {

                $_SESSION['order_success'] .=
                    ' Product inventory restored.';

            }

            header('Location: orders.php');
            exit;

        } catch (DomainException $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $error = $e->getMessage();

        } catch (Throwable $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log($e->getMessage());

            $error = 'Unable to update order status.';

        }

    }

}

// Retrieve orders

$orders = $pdo->query("
    SELECT *
    FROM orders
    ORDER BY created_at DESC, id DESC
")->fetchAll();

// Retrieve purchased products

$orderItems = $pdo->query("
    SELECT order_id,
           product_id,
           product_name,
           quantity,
           price,
           total
    FROM order_items
    ORDER BY id
")->fetchAll();

$itemsByOrder = [];

foreach ($orderItems as $item) {

    $itemsByOrder[$item['order_id']][] = $item;

}

foreach ($orders as &$order) {

    $order['items'] =
        $itemsByOrder[$order['id']] ?? [];

    $order['allowed_statuses'] =
        $transitions[$order['status']] ?? [];

}

unset($order);

// Calculate statistics

$totalOrders = count($orders);
$pendingOrders = 0;
$deliveredOrders = 0;
$cancelledOrders = 0;

foreach ($orders as $order) {

    if ($order['status'] === 'Pending') {
        $pendingOrders++;
    }

    if ($order['status'] === 'Delivered') {
        $deliveredOrders++;
    }

    if ($order['status'] === 'Cancelled') {
        $cancelledOrders++;
    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Order Management | TorqueX Admin</title>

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

                <h2>Order Management</h2>

                <span>Store Management / Orders</span>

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

                <span>ORDER CONTROL CENTER</span>

                <h1>Order Management</h1>

                <p>
                    Monitor customer purchases, manage order
                    processing and track delivery status.
                </p>

            </div>

            <i class="fa-solid fa-cart-shopping"></i>

        </section>

        <section class="admin-stats-grid">

            <?php

            $stats = [
                ['Total Orders', $totalOrders],
                ['Pending Orders', $pendingOrders],
                ['Delivered Orders', $deliveredOrders],
                ['Cancelled Orders', $cancelledOrders]
            ];

            foreach ($stats as $stat):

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

        <section class="admin-panel">

            <div class="admin-panel-heading">

                <div>

                    <h2>Customer Orders</h2>

                    <p id="admin-order-count">

                        <?= $totalOrders ?> orders

                    </p>

                </div>

            </div>

            <div class="admin-order-filters">

                <input type="search"
                       id="admin-order-search"
                       aria-label="Search orders"
                       placeholder="Search reference, customer or email...">

                <select id="admin-order-status-filter"
                        aria-label="Filter order status">

                    <option value="">All Statuses</option>

                    <?php foreach ($statuses as $status): ?>

                        <option value="<?= escapeHtml($status) ?>">

                            <?= escapeHtml($status) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="admin-table-wrapper">

                <table class="admin-table">

                    <thead>

                        <tr>

                            <th>Order Reference</th>
                            <th>Customer</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th>Action</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach ($orders as $order): ?>

                            <tr class="admin-order-row"
                                data-reference="<?= escapeHtml($order['order_reference']) ?>"
                                data-customer="<?= escapeHtml($order['first_name'] . ' ' . $order['last_name']) ?>"
                                data-email="<?= escapeHtml($order['email']) ?>"
                                data-status="<?= escapeHtml($order['status']) ?>">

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

                                    <?= escapeHtml($order['payment_method']) ?>

                                </td>

                                <td>

                                    <span class="admin-status status-<?= escapeHtml(strtolower($order['status'])) ?>">

                                        <?= escapeHtml($order['status']) ?>

                                    </span>

                                </td>

                                <td>

                                    <button type="button"
                                            class="admin-edit-btn view-order-btn"
                                            data-id="<?= (int) $order['id'] ?>">

                                        <i class="fa-solid fa-eye"></i>

                                        View Order

                                    </button>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

                <p id="admin-orders-empty"
                   class="admin-empty-message"
                   hidden>

                    No matching orders found.

                </p>

            </div>

        </section>

        <footer class="admin-footer">

            &copy; <?= date('Y') ?> TorqueX Administration

        </footer>

    </div>

</main>

<!-- Order Details Modal -->

<dialog id="order-modal" class="admin-modal order-modal">

    <div class="admin-modal-heading">

        <h2>Order Details</h2>

        <button type="button"
                id="close-order-modal"
                aria-label="Close">

            <i class="fa-solid fa-xmark"></i>

        </button>

    </div>

    <div class="admin-order-reference" id="detail-reference"></div>

    <div class="admin-order-details-grid">

        <section class="admin-order-detail-box">

            <h3>Customer Information</h3>

            <p id="detail-customer"></p>
            <p id="detail-email"></p>
            <p id="detail-phone"></p>

        </section>

        <section class="admin-order-detail-box">

            <h3>Shipping Address</h3>

            <p id="detail-address"></p>
            <p id="detail-city"></p>
            <p id="detail-province"></p>
            <p id="detail-postal"></p>

        </section>

        <section class="admin-order-detail-box">

            <h3>Order Information</h3>

            <p id="detail-date"></p>
            <p id="detail-payment"></p>
            <p id="detail-status"></p>

        </section>

        <section class="admin-order-detail-box">

            <h3>Customer Notes</h3>

            <p id="detail-notes"></p>

        </section>

    </div>

    <h3>Purchased Products</h3>

    <div class="admin-table-wrapper">

        <table class="admin-table">

            <thead>

                <tr>

                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Total</th>

                </tr>

            </thead>

            <tbody id="detail-order-items"></tbody>

        </table>

    </div>

    <div class="admin-order-totals">

        <div>

            <span>Subtotal</span>

            <strong id="detail-subtotal"></strong>

        </div>

        <div>

            <span>Delivery</span>

            <strong id="detail-delivery"></strong>

        </div>

        <div class="admin-order-grand-total">

            <span>Grand Total</span>

            <strong id="detail-total"></strong>

        </div>

    </div>

    <form method="POST" id="order-status-form">

        <input type="hidden"
               name="csrf_token"
               value="<?= escapeHtml(csrfToken()) ?>">

        <input type="hidden"
               name="order_id"
               id="update-order-id">

        <div class="admin-form-field">

            <label for="update-order-status">

                Update Order Status

            </label>

            <select name="status"
                    id="update-order-status"
                    required>
            </select>

        </div>

        <p class="admin-cancellation-warning"
           id="cancellation-warning"
           hidden>

            Cancelling this order will restore its product
            quantities to inventory. This action cannot be reversed.

        </p>

        <div class="admin-modal-actions">

            <button type="button"
                    class="admin-secondary-btn"
                    id="cancel-order-modal">

                Close

            </button>

            <button type="submit"
                    class="admin-primary-btn"
                    id="save-order-status">

                <i class="fa-solid fa-floppy-disk"></i>

                Update Status

            </button>

        </div>

    </form>

</dialog>

<script type="application/json" id="admin-orders-data">
<?= json_encode(
    $orders,
    JSON_HEX_TAG |
    JSON_HEX_AMP |
    JSON_HEX_APOS |
    JSON_HEX_QUOT
) ?>
</script>

<script src="../js/admin.js"></script>
<script src="../js/admin-orders.js"></script>

</body>
</html>
