
<?php
require_once __DIR__ . '/includes/auth.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>About Us | TorqueX</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/about.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Rajdhani:wght@400;500;600;700&display=swap">

</head>

<body>

<?php include __DIR__ . '/includes/header.php'; ?>

<main class="about-page">

    <section class="about-hero">

        <span>THE STORY BEHIND TORQUEX</span>

        <h1>DRIVEN BY PASSION.<br>
            <em>BUILT FOR PERFORMANCE.</em>
        </h1>

        <p>
            Connecting automotive enthusiasts with a smarter
            digital automotive shopping experience.
        </p>

        <a href="shop.php" class="about-btn">
            Explore Our Collection
            <i class="fa-solid fa-arrow-right"></i>
        </a>

    </section>

    <section class="about-story">

        <div class="about-story-image">

            <img src="assets/images/garage/workshop.jpg"
                 alt="Automotive maintenance workshop">

        </div>

        <div class="about-story-content">

            <span class="about-label">WHO WE ARE</span>

            <h2>More Than an Auto Parts Store</h2>

            <p>
                TorqueX is an automotive e-commerce platform
                designed to simplify the way drivers discover
                automotive parts, accessories and maintenance
                solutions.
            </p>

            <p>
                Our platform combines product discovery,
                digital shopping, vehicle selection and
                maintenance cost estimation in one place.
            </p>

            <p>
                Developed as an academic ICT project, TorqueX
                demonstrates how modern web technologies and
                cybersecurity principles can work together
                to create a functional e-commerce experience.
            </p>

        </div>

    </section>

    <section class="about-stats">

        <div>
            <i class="fa-solid fa-layer-group"></i>
            <h2>6</h2>
            <p>Product Categories</p>
        </div>

        <div>
            <i class="fa-solid fa-screwdriver-wrench"></i>
            <h2>10</h2>
            <p>Maintenance Services</p>
        </div>

        <div>
            <i class="fa-solid fa-newspaper"></i>
            <h2>6</h2>
            <p>Automotive Articles</p>
        </div>

        <div>
            <i class="fa-solid fa-car"></i>
            <h2>1</h2>
            <p>Integrated Platform</p>
        </div>

    </section>

    <section class="about-values">

        <span class="about-label">WHAT DRIVES US</span>

        <h2>Our Core Values</h2>

        <div class="about-values-grid">

            <article>
                <i class="fa-solid fa-bullseye"></i>
                <h3>Our Mission</h3>
                <p>
                    Make automotive shopping simpler,
                    more informative and accessible.
                </p>
            </article>

            <article>
                <i class="fa-solid fa-eye"></i>
                <h3>Our Vision</h3>
                <p>
                    Create a connected digital experience
                    for automotive enthusiasts and everyday drivers.
                </p>
            </article>

            <article>
                <i class="fa-solid fa-shield-halved"></i>
                <h3>Security First</h3>
                <p>
                    Apply secure authentication, input validation
                    and responsible database management.
                </p>
            </article>

            <article>
                <i class="fa-solid fa-lightbulb"></i>
                <h3>Innovation</h3>
                <p>
                    Combine traditional e-commerce with smart
                    vehicle tools and maintenance estimation.
                </p>
            </article>

        </div>

    </section>

    <section class="about-technology">

        <span class="about-label">BUILT WITH TECHNOLOGY</span>

        <h2>Behind the Platform</h2>

        <p>
            TorqueX combines frontend development,
            server-side programming and relational databases.
        </p>

        <div class="about-tech-grid">

            <div>
                <i class="fa-brands fa-html5"></i>
                HTML5
            </div>

            <div>
                <i class="fa-brands fa-css3-alt"></i>
                CSS3
            </div>

            <div>
                <i class="fa-brands fa-js"></i>
                JavaScript
            </div>

            <div>
                <i class="fa-brands fa-php"></i>
                PHP
            </div>

            <div>
                <i class="fa-solid fa-database"></i>
                MySQL
            </div>

            <div>
                <i class="fa-brands fa-github"></i>
                GitHub
            </div>

        </div>

    </section>

    <section class="about-cta">

        <h2>YOUR JOURNEY. YOUR PERFORMANCE.</h2>

        <p>Discover what TorqueX has to offer.</p>

        <a href="shop.php" class="about-btn">
            Shop Collection
        </a>

        <a href="maintenance.php" class="about-btn outline">
            Explore Smart Garage
        </a>

    </section>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>

<script src="js/main.js"></script>
<script src="js/products.js"></script>
<script src="js/header.js"></script>
<script src="js/footer.js"></script>

</body>
</html>
