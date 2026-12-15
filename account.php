
<?php

require_once __DIR__ . '/includes/auth.php';

requireLogin();

require_once __DIR__ . '/config/database.php';

header('Cache-Control: no-store');

// Retrieve customer information

$stmt = $pdo->prepare("
    SELECT id, first_name, last_name,
           email, phone, role, created_at
    FROM users
    WHERE id = ?
");

$stmt->execute([$_SESSION['user_id']]);

$user = $stmt->fetch();

if (!$user) {
    http_response_code(403);
    exit('Account unavailable.');
}

// Retrieve customer orders

$stmt = $pdo->prepare("
    SELECT order_reference, total, status, created_at
    FROM orders
    WHERE user_id = ?
    ORDER BY created_at DESC
");

$stmt->execute([$user['id']]);

$orders = $stmt->fetchAll();

$totalSpent = 0;
$activeOrders = 0;

foreach ($orders as $order) {

    if ($order['status'] === 'Delivered') {
        $totalSpent += $order['total'];
    }

    if (in_array($order['status'], [
        'Pending',
        'Confirmed',
        'Processing',
        'Shipped'
    ])) {
        $activeOrders++;
    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Customer Dashboard | TorqueX</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/account.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Rajdhani:wght@400;500;600;700&display=swap">

</head>

<body>

<?php include __DIR__ . '/includes/header.php'; ?>

<main class="account-page">

    <div class="account-breadcrumb">
        <a href="index.php">Home</a> / My Account
    </div>

    <div class="dashboard-heading">

        <span>TORQUEX CUSTOMER PORTAL</span>

        <h1>
            MY <em>DASHBOARD</em>
        </h1>

        <p>
            Manage your account and automotive collection.
        </p>

    </div>

    <div class="dashboard-layout">

        <!-- Sidebar -->

        <aside class="dashboard-sidebar">

            <div class="dashboard-user">

                <div class="user-avatar">

                    <i class="fa-solid fa-user"></i>

                </div>

                <h3 id="sidebar-user-name">

                    <?= escapeHtml(
                        $user['first_name'] . ' ' .
                        $user['last_name']
                    ) ?>

                </h3>

                <span>

                    <?= escapeHtml(ucfirst($user['role'])) ?>

                </span>

            </div>

            <nav class="dashboard-nav">

                <button type="button"
                        class="dashboard-tab active"
                        data-panel="overview">

                    <i class="fa-solid fa-gauge-high"></i>
                    Overview

                </button>

                <button type="button"
                        class="dashboard-tab"
                        data-panel="orders">

                    <i class="fa-solid fa-box"></i>
                    My Orders

                </button>

                <button type="button"
                        class="dashboard-tab"
                        data-panel="profile">

                    <i class="fa-regular fa-user"></i>
                    My Profile

                </button>

                <button type="button"
                        class="dashboard-tab"
                        data-panel="garage">

                    <i class="fa-solid fa-car"></i>
                    My Garage

                </button>

                <a href="wishlist.php">

                    <i class="fa-regular fa-heart"></i>
                    Wishlist

                </a>

                <a href="cart.php">

                    <i class="fa-solid fa-cart-shopping"></i>
                    Shopping Cart

                </a>

                <form action="logout.php" method="POST">

                    <input type="hidden"
                           name="csrf_token"
                           value="<?= escapeHtml(csrfToken()) ?>">

                    <button type="submit" class="dashboard-logout">

                        <i class="fa-solid fa-right-from-bracket"></i>
                        Logout

                    </button>

                </form>

            </nav>

        </aside>

        <!-- Dashboard Content -->

        <div class="dashboard-content">

            <!-- Overview -->

            <section class="dashboard-panel" id="overview">

                <div class="dashboard-welcome">

                    <span>WELCOME BACK</span>

                    <h2 id="welcome-name">

                        <?= escapeHtml($user['first_name']) ?>

                    </h2>

                    <p>
                        Your automotive journey continues here.
                    </p>

                    <a href="shop.php">EXPLORE COLLECTION</a>

                </div>

                <div class="dashboard-stats">

                    <div class="dashboard-stat">

                        <i class="fa-solid fa-box"></i>

                        <strong><?= count($orders) ?></strong>

                        <span>Total Orders</span>

                    </div>

                    <div class="dashboard-stat">

                        <i class="fa-solid fa-truck-fast"></i>

                        <strong><?= $activeOrders ?></strong>

                        <span>Active Orders</span>

                    </div>

                    <div class="dashboard-stat">

                        <i class="fa-regular fa-heart"></i>

                        <strong id="dashboard-wishlist-count">0</strong>

                        <span>Saved Products</span>

                    </div>

                    <div class="dashboard-stat">

                        <i class="fa-solid fa-wallet"></i>

                        <strong>
                            Rs. <?= number_format($totalSpent) ?>
                        </strong>

                        <span>Total Spent</span>

                    </div>

                </div>

                <div class="dashboard-card">

                    <h2>QUICK ACCESS</h2>

                    <div class="dashboard-quick-links">

                        <a href="shop.php">
                            <i class="fa-solid fa-store"></i>
                            Browse Products
                        </a>

                        <a href="maintenance.php">
                            <i class="fa-solid fa-wrench"></i>
                            Maintenance Calculator
                        </a>

                        <a href="wishlist.php">
                            <i class="fa-regular fa-heart"></i>
                            Saved Products
                        </a>

                        <a href="blog.php">
                            <i class="fa-regular fa-newspaper"></i>
                            Automotive Guides
                        </a>

                    </div>

                </div>

            </section>

            <!-- Orders -->

            <section class="dashboard-panel" id="orders" hidden>

                <div class="dashboard-card">

                    <h2>MY ORDER HISTORY</h2>

                    <?php if (empty($orders)): ?>

                        <div class="dashboard-empty">

                            <i class="fa-solid fa-box-open"></i>

                            <h3>No Orders Yet</h3>

                            <p>Your database-linked orders will appear here.</p>

                            <a href="shop.php">START SHOPPING</a>

                        </div>

                    <?php else: ?>

                        <div class="dashboard-table-wrapper">

                            <table class="dashboard-table">

                                <thead>

                                    <tr>
                                        <th>Order Reference</th>
                                        <th>Date</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                    </tr>

                                </thead>

                                <tbody>

                                    <?php foreach ($orders as $order): ?>

                                        <tr>

                                            <td>
                                                <?= escapeHtml($order['order_reference']) ?>
                                            </td>

                                            <td>
                                                <?= date('d M Y', strtotime($order['created_at'])) ?>
                                            </td>

                                            <td>
                                                Rs. <?= number_format($order['total']) ?>
                                            </td>

                                            <td>

                                                <span class="order-status status-<?= escapeHtml(strtolower($order['status'])) ?>">

                                                    <?= escapeHtml($order['status']) ?>

                                                </span>

                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                </tbody>

                            </table>

                        </div>

                    <?php endif; ?>

                </div>

            </section>

            <!-- Profile -->

            <section class="dashboard-panel" id="profile" hidden>

                <div class="dashboard-card">

                    <h2>PERSONAL INFORMATION</h2>

                    <form id="profile-form">

                        <input type="hidden"
                               name="csrf_token"
                               value="<?= escapeHtml(csrfToken()) ?>">

                        <div class="profile-grid">

                            <div class="profile-field">

                                <label for="profile-first-name">
                                    First Name
                                </label>

                                <input type="text"
                                       id="profile-first-name"
                                       name="first_name"
                                       maxlength="60"
                                       value="<?= escapeHtml($user['first_name']) ?>"
                                       required>

                            </div>

                            <div class="profile-field">

                                <label for="profile-last-name">
                                    Last Name
                                </label>

                                <input type="text"
                                       id="profile-last-name"
                                       name="last_name"
                                       maxlength="60"
                                       value="<?= escapeHtml($user['last_name']) ?>"
                                       required>

                            </div>

                            <div class="profile-field">

                                <label for="profile-email">
                                    Email Address
                                </label>

                                <input type="email"
                                       id="profile-email"
                                       value="<?= escapeHtml($user['email']) ?>"
                                       readonly>

                            </div>

                            <div class="profile-field">

                                <label for="profile-phone">
                                    Phone Number
                                </label>

                                <input type="tel"
                                       id="profile-phone"
                                       name="phone"
                                       maxlength="20"
                                       value="<?= escapeHtml($user['phone']) ?>"
                                       required>

                            </div>

                        </div>

                        <button type="submit" id="save-profile">

                            <i class="fa-solid fa-floppy-disk"></i>
                            SAVE CHANGES

                        </button>

                        <p id="profile-message" role="status"></p>

                    </form>

                </div>

                <div class="dashboard-card">

                    <h2>ACCOUNT DETAILS</h2>

                    <p>

                        Member Since:

                        <?= date('d F Y', strtotime($user['created_at'])) ?>

                    </p>

                    <p>

                        Account Type:

                        <?= escapeHtml(ucfirst($user['role'])) ?>

                    </p>

                </div>

            </section>

            <!-- My Garage -->

            <section class="dashboard-panel" id="garage" hidden>

                <div class="dashboard-card">

                    <h2>MY SAVED VEHICLE</h2>

                    <div class="saved-vehicle-card">

                        <i class="fa-solid fa-car-side"></i>

                        <div>

                            <h3 id="garage-vehicle-name">
                                No Vehicle Selected
                            </h3>

                            <p id="garage-vehicle-year">
                                Select a vehicle using our Vehicle Finder.
                            </p>

                        </div>

                    </div>

                    <div class="garage-dashboard-actions">

                        <a href="index.php#vehicle-finder">
                            SELECT VEHICLE
                        </a>

                        <a href="maintenance.php">
                            CALCULATE MAINTENANCE
                        </a>

                    </div>

                    <button type="button"
                            id="remove-saved-vehicle"
                            hidden>

                        Remove Saved Vehicle

                    </button>

                </div>

                <div class="dashboard-card">

                    <h2>MAINTENANCE HISTORY</h2>

                    <div id="dashboard-maintenance-history"></div>

                    <a href="maintenance.php" class="dashboard-action">

                        OPEN SMART GARAGE

                    </a>

                </div>

            </section>

        </div>

    </div>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>

<script src="js/header.js"></script>
<script src="js/footer.js"></script>
<script src="js/account.js"></script>

</body>
</html>
