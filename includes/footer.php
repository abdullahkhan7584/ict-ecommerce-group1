
<!-- =====================================
     TORQUEX PROFESSIONAL FOOTER
====================================== -->

<footer class="torquex-footer" id="footer">

    <!-- Top support banner -->

    <div class="footer-support-banner">

        <div class="footer-support-content">

            <div class="footer-support-icon">
                <i class="fas fa-headset"></i>
            </div>

            <div>
                <h3>NEED HELP WITH YOUR VEHICLE?</h3>

                <p>
                    Plan your next service with TorqueX Smart Garage.
                </p>
            </div>

        </div>

        <a href="maintenance.php" class="footer-support-btn">

            EXPLORE SMART GARAGE

            <i class="fas fa-arrow-right"></i>

        </a>

    </div>


    <!-- Main footer -->

    <div class="footer-main">

        <div class="footer-grid">

            <!-- Brand information -->

            <div class="footer-brand">

                <a href="index.php" class="footer-logo">
                    TORQUE<span>X</span>
                </a>

                <span class="footer-tagline">
                    DRIVEN BY PERFORMANCE
                </span>

                <p>
                    Your destination for automotive parts,
                    performance upgrades, accessories and
                    smart vehicle maintenance solutions.
                </p>

                <div class="footer-location">

                    <i class="fas fa-location-dot"></i>

                    <span>Pakistan</span>

                </div>

                <div class="footer-brand-note">

                    <i class="fas fa-car"></i>

                    Built for automotive enthusiasts.

                </div>

            </div>


            <!-- Quick links -->

            <div class="footer-column">

                <h3>QUICK LINKS</h3>

                <ul>

                    <li>
                        <a href="index.php">Home</a>
                    </li>

                    <li>
                        <a href="index.php#featured-products">
                            Featured Products
                        </a>
                    </li>

                    <li>
                        <a href="index.php#categories">
                            Shop by Category
                        </a>
                    </li>

                    <li>
                        <a href="maintenance.php">
                            Smart Garage
                        </a>
                    </li>

                    <li>
                        <a href="blog.php">
                            Automotive Journal
                        </a>
                    </li>

                    <li>
                        <a href="index.php#promotions">
                            Exclusive Offers
                        </a>
                    </li>

                </ul>

            </div>


            <!-- Product categories -->

            <div class="footer-column">

                <h3>PRODUCT CATEGORIES</h3>

                <ul>

                    <?php

                    $footerCategories = [
                        "Engine Parts",
                        "Braking Systems",
                        "Suspension",
                        "Wheels & Tyres",
                        "Lighting",
                        "Accessories"
                    ];

                    foreach ($footerCategories as $category):

                    ?>

                        <li>

                            <a href="index.php#categories">

                                <?= htmlspecialchars($category) ?>

                            </a>

                        </li>

                    <?php endforeach; ?>

                </ul>

            </div>


            <!-- Customer care -->

            <div class="footer-column">

                <h3>CUSTOMER CARE</h3>

                <ul>

                    <li>
                        <a href="maintenance.php">
                            Maintenance Calculator
                        </a>
                    </li>

                    <li>
                        <a href="article.php?id=1">
                            Vehicle Maintenance Tips
                        </a>
                    </li>

                    <li>
                        <a href="index.php#why-choose">
                            Why Choose TorqueX
                        </a>
                    </li>

                    <li>
                        <a href="index.php#newsletter">
                            Newsletter Subscription
                        </a>
                    </li>

                    <li>
                        <a href="blog.php">
                            Automotive Guides
                        </a>
                    </li>

                </ul>

            </div>

        </div>


        <!-- Technology and service strip -->

        <div class="footer-trust-strip">

            <div class="footer-trust-item">

                <i class="fas fa-shield-halved"></i>

                <div>
                    <h4>Privacy Focused</h4>
                    <p>Responsible data handling</p>
                </div>

            </div>

            <div class="footer-trust-item">

                <i class="fas fa-calculator"></i>

                <div>
                    <h4>Smart Maintenance</h4>
                    <p>Plan your service expenses</p>
                </div>

            </div>

            <div class="footer-trust-item">

                <i class="fas fa-tags"></i>

                <div>
                    <h4>Transparent Pricing</h4>
                    <p>Clear product prices</p>
                </div>

            </div>

            <div class="footer-trust-item">

                <i class="fas fa-gauge-high"></i>

                <div>
                    <h4>Performance Driven</h4>
                    <p>Automotive focused</p>
                </div>

            </div>

        </div>


        <!-- Copyright section -->

        <div class="footer-bottom">

            <div class="footer-copyright">

                <p>
                    &copy; <?= date('Y') ?> TorqueX.
                    All rights reserved.
                </p>

                <span>
                    Driven by passion. Built for performance.
                </span>

            </div>

            <div class="footer-bottom-links">

                <a href="index.php">Home</a>

                <a href="blog.php">Journal</a>

                <a href="maintenance.php">Smart Garage</a>

            </div>

        </div>

    </div>

</footer>


<!-- Back to top button -->

<button
    type="button"
    id="back-to-top"
    class="back-to-top"
    title="Back to top"
    aria-label="Back to top"
    hidden
>

    <i class="fas fa-arrow-up"></i>

</button>
