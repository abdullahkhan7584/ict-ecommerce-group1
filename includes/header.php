
<?php

$currentPage = basename($_SERVER['PHP_SELF']);

?>

<header class="torquex-header">

    <!-- Top Announcement Bar -->

    <div class="tx-top-bar">

        <span>
            <i class="fa-solid fa-truck-fast"></i>
            Nationwide Delivery Across Pakistan
        </span>

        <span>
            <i class="fa-solid fa-gear"></i>
            Built for Automotive Enthusiasts
        </span>

    </div>


    <!-- Main Navigation -->

    <div class="tx-navbar">

        <!-- Logo -->

        <a href="index.php" class="tx-logo">

            TORQUE<span>X</span>

            <small>PERFORMANCE REDEFINED</small>

        </a>


        <!-- Navigation Links -->

        <nav class="tx-nav" id="tx-navigation">

            <a href="index.php"
               class="<?= $currentPage === 'index.php' ? 'tx-active' : '' ?>">
                Home
            </a>

            <a href="shop.php"
               class="<?= $currentPage === 'shop.php' || $currentPage === 'product.php' ? 'tx-active' : '' ?>">
                Shop
            </a>

            <a href="index.php#categories">
                Categories
            </a>

            <a href="maintenance.php"
               class="<?= $currentPage === 'maintenance.php' ? 'tx-active' : '' ?>">

                <i class="fa-solid fa-wrench"></i>
                Smart Garage

            </a>

            <a href="blog.php"
               class="<?= $currentPage === 'blog.php' || $currentPage === 'article.php' ? 'tx-active' : '' ?>">
                Blog
            </a>

            <a href="about.php"
            class="<?= $currentPage === 'about.php' ? 'tx-active' : '' ?>">
                About Us
            </a>

            <a href="contact.php"
   class="<?= $currentPage === 'contact.php' ? 'tx-active' : '' ?>">
    Contact
</a>
        </nav>


        <!-- Header Icons -->

        <div class="tx-header-actions">

            <!-- Search -->

            <button type="button"
                    class="tx-icon-btn"
                    id="tx-search-toggle"
                    aria-label="Toggle search"
                    aria-controls="tx-search-panel"
                    aria-expanded="false">

                <i class="fa-solid fa-magnifying-glass"></i>

            </button>


            <!-- Account -->

          <a href="account.php"
   class="tx-icon-btn"
   aria-label="My Account"
   title="My Account">

    <i class="fa-regular fa-user"></i>

</a>


            <!-- Wishlist -->

            <a href="wishlist.php"
   class="tx-icon-btn"
   aria-label="My Wishlist"
   title="My Wishlist">

    <i class="fa-regular fa-heart"></i>

</a>


            <!-- Shopping Cart -->

            <a href="cart.php"
   class="tx-icon-btn tx-cart"
   aria-label="Shopping Cart">

    <i class="fa-solid fa-cart-shopping"></i>

    <span id="cart-count">0</span>

</a>


            <!-- Mobile Menu -->

            <button type="button"
                    class="tx-icon-btn tx-menu-toggle"
                    id="tx-menu-toggle"
                    aria-label="Toggle navigation"
                    aria-controls="tx-navigation"
                    aria-expanded="false">

                <i class="fa-solid fa-bars"></i>

            </button>

        </div>

    </div>


    <!-- Expandable Search Panel -->

    <div class="tx-search-panel"
         id="tx-search-panel"
         hidden>

        <div class="tx-search-container">

            <form action="shop.php"
                  method="GET"
                  class="tx-search-form"
                  role="search">

                <i class="fa-solid fa-magnifying-glass"></i>

                <input type="search"
                       name="search"
                       id="tx-search-input"
                       placeholder="Search automotive parts, accessories and upgrades..."
                       aria-label="Search automotive parts"
                       maxlength="100"
                       required>

                <button type="submit">

                    SEARCH

                    <i class="fa-solid fa-arrow-right"></i>

                </button>

            </form>


            <!-- Popular Searches -->

            <div class="tx-popular-searches">

                <span>Popular Searches:</span>

                <a href="shop.php?search=turbocharger">
                    Turbocharger
                </a>

                <a href="shop.php?search=brake">
                    Brake Pads
                </a>

                <a href="shop.php?search=alloy">
                    Alloy Wheels
                </a>

                <a href="shop.php?search=LED">
                    LED Lights
                </a>

            </div>

        </div>

    </div>

</header>
