
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>TorqueX | Engineered for Performance</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="css/vehicle-finder.css">
    <link rel="stylesheet" href="css/categories.css">
    <link rel="stylesheet" href="css/products.css">
    <link rel="stylesheet" href="css/smart-garage.css">
    <link rel="stylesheet" href="css/promotions.css">
    <link rel="stylesheet" href="css/why-choose.css">
    <link rel="stylesheet" href="css/blog.css">
    <link rel="stylesheet" href="css/newsletter.css">
    <link rel="stylesheet" href="css/footer.css">
   

    <!-- Google Fonts -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="css/header.css">
</head>

<body>

    <?php include 'includes/header.php'; ?>

    <main>

        <!-- Hero Slider -->
        <section class="hero-slider" aria-label="Featured promotions">

            <!-- Slide 1 -->
            <div class="hero-slide slide-one active">

                <div class="hero-content">

                    <span class="hero-label">
                        BUILT FOR THE DRIVEN
                    </span>

                    <h1>
                        UNLEASH YOUR<br>
                        CAR'S <span>POTENTIAL.</span>
                    </h1>

                    <p>
                        Premium automotive parts. Maximum
                        performance. Zero compromise.
                    </p>

                    <div class="hero-buttons">

                        <a href="shop.php" class="btn-primary">
                            EXPLORE PARTS
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>

                        <a href="about.php" class="btn-secondary">
                            DISCOVER TORQUEX
                        </a>

                    </div>

                </div>

            </div>

            <!-- Slide 2 -->
            <div class="hero-slide slide-two" inert>

                <div class="hero-content">

                    <span class="hero-label">
                        ENGINEERED TO EXCEL
                    </span>

                    <h2>
                        PRECISION IN<br>
                        EVERY <span>PART.</span>
                    </h2>

                    <p>
                        Discover premium components designed
                        for automotive enthusiasts.
                    </p>

                    <div class="hero-buttons">

                        <a href="shop.php" class="btn-primary">
                            SHOP COLLECTION
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>

                    </div>

                </div>

            </div>

            <!-- Slide 3 -->
            <div class="hero-slide slide-three" inert>

                <div class="hero-content">

                    <span class="hero-label">
                        PERFORMANCE WITHOUT LIMITS
                    </span>

                    <h2>
                        BUILT TO<br>
                        GO <span>BEYOND.</span>
                    </h2>

                    <p>
                        Upgrade your driving experience with
                        performance parts and accessories.
                    </p>

                    <div class="hero-buttons">

                        <a href="shop.php" class="btn-primary">
                            UPGRADE NOW
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>

                    </div>

                </div>

            </div>

            <!-- Previous and Next Buttons -->
            <div class="slider-controls">

                <button id="prev-slide" aria-label="Previous slide">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>

                <button id="next-slide" aria-label="Next slide">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>

                <button id="pause-slider" aria-label="Pause slideshow">
                    <i class="fa-solid fa-pause"></i>
                </button>

            </div>

            <!-- Slide Indicators -->
            <div class="slider-dots">

                <button class="dot active" aria-label="Slide 1"></button>
                <button class="dot" aria-label="Slide 2"></button>
                <button class="dot" aria-label="Slide 3"></button>

            </div>

            <!-- Slide Counter -->
            <div class="slide-counter">
                <span id="current-slide">01</span>
                <span class="total-slides">/ 03</span>
            </div>

        </section>

        <?php include 'includes/vehicle-finder.php'; ?>

        <?php include 'includes/categories.php'; ?>

        <?php include 'includes/featured-products.php'; ?>
        
        <?php include 'includes/smart-garage.php'; ?>

        <?php include 'includes/promotions.php'; ?>

        <?php include 'includes/why-choose.php'; ?>

        <?php include 'includes/blog.php'; ?>

        <?php include 'includes/newsletter.php'; ?>

        <?php include __DIR__ . '/includes/footer.php'; ?>

    </main>

    <script src="js/main.js"></script>
    <script src="js/slider.js"></script>
    <script src="js/vehicle-finder.js"></script>
    <script src="js/products.js"></script>
    <script src="js/newsletter.js"></script>
    <script src="js/footer.js"></script>
    <script src="js/header.js"></script>
</body>
</html>
