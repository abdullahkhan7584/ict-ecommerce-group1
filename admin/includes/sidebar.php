
<?php

require_once __DIR__ . '/admin-auth.php';

/** @var array $adminUser */

$currentPage = basename($_SERVER['PHP_SELF']);

$adminLinks = [
    ['index.php', 'fa-gauge-high', 'Dashboard'],
    ['products.php', 'fa-boxes-stacked', 'Products'],
    ['orders.php', 'fa-cart-shopping', 'Orders'],
    ['customers.php', 'fa-users', 'Customers'],
    ['subscribers.php', 'fa-envelope', 'Subscribers'],
    ['security.php', 'fa-shield-halved', 'Security Logs']
];

?>

<aside class="admin-sidebar" id="admin-sidebar">

    <a href="index.php" class="admin-logo">

        TORQUE<span>X</span>

        <small>ADMINISTRATION</small>

    </a>

    <div class="admin-profile">

        <div class="admin-avatar">

            <i class="fa-solid fa-user-shield"></i>

        </div>

        <div>

            <strong>
                <?= escapeHtml($adminUser['first_name']) ?>
            </strong>

            <small>Administrator</small>

        </div>

    </div>

    <div class="admin-nav-label">STORE MANAGEMENT</div>

    <nav class="admin-navigation">

        <?php foreach ($adminLinks as $link): ?>

            <a href="<?= escapeHtml($link[0]) ?>"
               class="<?= $currentPage === $link[0] ? 'active' : '' ?>">

                <i class="fa-solid <?= escapeHtml($link[1]) ?>"></i>

                <?= escapeHtml($link[2]) ?>

            </a>

        <?php endforeach; ?>

    </nav>

    <div class="admin-nav-label">GENERAL</div>

    <nav class="admin-navigation">

        <a href="../index.php">

            <i class="fa-solid fa-globe"></i>
            View Website

        </a>

        <a href="../account.php">

            <i class="fa-solid fa-user"></i>
            My Account

        </a>

        <form action="../logout.php" method="POST">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= escapeHtml(csrfToken()) ?>">

            <button type="submit" class="admin-logout">

                <i class="fa-solid fa-right-from-bracket"></i>
                Logout

            </button>

        </form>

    </nav>

    <div class="admin-sidebar-footer">

        <span class="system-dot"></span>

        Database Connected

        <small>TorqueX Management System</small>

    </div>

</aside>
