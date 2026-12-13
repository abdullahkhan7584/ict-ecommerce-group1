<!-- Announcement Bar -->
<div class="announcement-bar">
    Nationwide Delivery Across Pakistan |
    Premium Automotive Parts
</div>

<!-- Main Navigation -->
<header class="main-header">

    <a href="index.php" class="logo">
        <span class="logo-name">TORQUE<span>X</span></span>
        <span class="tagline">Engineered for Performance</span>
    </a>

    <nav class="navigation" id="navigation">
        <a href="index.php">Home</a>
        <a href="shop.php">Shop</a>
        <a href="about.php">About Us</a>
        <a href="blog.php">Blog</a>
        <a href="contact.php">Contact</a>
        <a href="maintenance.php"
        class="<?= basename($_SERVER['PHP_SELF']) === 'maintenance.php' ? 'nav-active' : '' ?>">

            <i class="fas fa-wrench"></i>
             Smart Garage

</a>
</a>
    </nav>

    <div class="header-actions">
        <a href="shop.php" title="Search Products">
            <i class="fa-solid fa-magnifying-glass"></i>
        </a>

        <a href="login.php" title="My Account">
            <i class="fa-regular fa-user"></i>
        </a>

        <a href="shop.php" class="cart-icon" title="Shopping Cart">
            <i class="fa-solid fa-cart-shopping"></i>
            <span id="cart-count">0</span>
        </a>

        <button class="menu-toggle" id="menu-toggle"
                aria-label="Toggle navigation"
                aria-controls="navigation"
                aria-expanded="false">
            <i class="fa-solid fa-bars"></i>
        </button>
    </div>

</header>