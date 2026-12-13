
<!-- =====================================
     WHY CHOOSE TORQUEX
====================================== -->

<?php

$advantages = [

    [
        "icon" => "fa-car",
        "title" => "Smart Vehicle Finder",
        "description" => "Select your vehicle manufacturer,
        model and year to personalize your shopping experience."
    ],

    [
        "icon" => "fa-calculator",
        "title" => "Maintenance Calculator",
        "description" => "Estimate maintenance expenses,
        explore service suggestions and plan your next service."
    ],

    [
        "icon" => "fa-gauge-high",
        "title" => "Performance Upgrades",
        "description" => "Explore automotive performance parts,
        accessories and upgrades for your vehicle."
    ],

    [
        "icon" => "fa-shield-halved",
        "title" => "Quality Focused",
        "description" => "Discover our selected range of
        automotive components and accessories."
    ],

    [
        "icon" => "fa-wallet",
        "title" => "Transparent Pricing",
        "description" => "View product prices and estimated
        maintenance costs before making a decision."
    ],

    [
        "icon" => "fa-heart",
        "title" => "Personalized Experience",
        "description" => "Save your favourite products,
        vehicle information and maintenance estimates."
    ]

];

?>

<section class="why-choose-section" id="why-choose">

    <!-- Section heading -->

    <div class="why-choose-heading">

        <span class="why-choose-label">
            THE TORQUEX ADVANTAGE
        </span>

        <h2>
            WHY CHOOSE <span>TORQUEX?</span>
        </h2>

        <p>
            More than a parts store.
            Your complete automotive companion.
        </p>

    </div>


    <!-- Advantage cards -->

    <div class="why-choose-grid">

        <?php foreach ($advantages as $index => $advantage): ?>

            <article class="advantage-card">

                <div class="advantage-top">

                    <div class="advantage-icon">

                        <i class="fas <?= htmlspecialchars($advantage['icon']) ?>"></i>

                    </div>

                    <span class="advantage-number">

                        <?= sprintf("%02d", $index + 1) ?>

                    </span>

                </div>

                <h3>

                    <?= htmlspecialchars($advantage['title']) ?>

                </h3>

                <p>

                    <?= htmlspecialchars($advantage['description']) ?>

                </p>

                <div class="advantage-line"></div>

            </article>

        <?php endforeach; ?>

    </div>

</section>
