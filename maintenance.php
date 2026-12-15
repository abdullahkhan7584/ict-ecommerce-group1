
<?php

// TorqueX Smart Garage
// Maintenance services: ID, Name, Icon, Parts, Labour

$services = [
    ["oil", "Engine Oil Replacement", "fa-oil-can", 5500, 500],
    ["oil-filter", "Oil Filter Replacement", "fa-filter", 1200, 200],
    ["air-filter", "Air Filter Replacement", "fa-wind", 2500, 300],
    ["brakes", "Brake Pads Replacement", "fa-car", 8500, 1500],
    ["coolant", "Coolant Replacement", "fa-temperature-low", 3000, 800],
    ["alignment", "Wheel Alignment", "fa-circle-notch", 0, 2000],
    ["spark-plugs", "Spark Plug Replacement", "fa-bolt", 4000, 1000],
    ["battery", "Battery Replacement", "fa-car-battery", 18000, 500],
    ["transmission", "Transmission Fluid", "fa-cogs", 7500, 1500],
    ["inspection", "General Vehicle Inspection", "fa-clipboard-check", 0, 1500]
];

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Smart Garage | TorqueX</title>

    <!-- Website stylesheets -->

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="css/maintenance.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/header.css">

    <!-- Font Awesome -->

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- Google Fonts -->

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Rajdhani:wght@400;500;600;700&display=swap"
          rel="stylesheet">

</head>

<body>

    <!-- =====================================
         WEBSITE HEADER
    ====================================== -->

    <?php include __DIR__ . '/includes/header.php'; ?>


    <main class="maintenance-page">

        <!-- =====================================
             SECTION 1: PAGE HERO
        ====================================== -->

        <section class="maintenance-hero">

            <div class="maintenance-breadcrumb">

                <a href="index.php">Home</a>

                <i class="fas fa-chevron-right"></i>

                <span>Smart Garage</span>

            </div>

            <span class="maintenance-label">

                <i class="fas fa-wrench"></i>

                TORQUEX SMART GARAGE

            </span>

            <h1>

                CAR MAINTENANCE

                <span>CALCULATOR</span>

            </h1>

            <p>
                Estimate your maintenance expenses,
                plan your next service and keep your
                vehicle performing at its best.
            </p>

        </section>


        <!-- =====================================
             SECTION 2: MAINTENANCE CALCULATOR
        ====================================== -->

        <section class="maintenance-layout">

            <!-- LEFT PANEL: Calculator form -->

            <div class="maintenance-panel">

                <form id="maintenance-form">

                    <h2>

                        <i class="fas fa-car"></i>

                        Vehicle Information

                    </h2>

                    <div id="saved-vehicle-message"
                         class="saved-vehicle-message">

                        Select your vehicle below.

                    </div>


                    <!-- Vehicle information fields -->

                    <div class="maintenance-fields">

                        <!-- Manufacturer -->

                        <div class="maintenance-field">

                            <label for="maintenance-brand">
                                Manufacturer
                            </label>

                            <select id="maintenance-brand"
                                    required>

                                <option value="">
                                    Select Brand
                                </option>

                            </select>

                        </div>


                        <!-- Vehicle model -->

                        <div class="maintenance-field">

                            <label for="maintenance-model">
                                Vehicle Model
                            </label>

                            <select id="maintenance-model"
                                    required
                                    disabled>

                                <option value="">
                                    Select Model
                                </option>

                            </select>

                        </div>


                        <!-- Manufacturing year -->

                        <div class="maintenance-field">

                            <label for="maintenance-year">
                                Manufacturing Year
                            </label>

                            <select id="maintenance-year"
                                    required>

                                <option value="">
                                    Select Year
                                </option>

                            </select>

                        </div>


                        <!-- Current mileage -->

                        <div class="maintenance-field">

                            <label for="current-mileage">
                                Current Mileage (km)
                            </label>

                            <input type="number"
                                   id="current-mileage"
                                   placeholder="e.g. 50000"
                                   min="0"
                                   max="2000000"
                                   step="1"
                                   required>

                        </div>


                        <!-- Last service mileage -->

                        <div class="maintenance-field">

                            <label for="last-service">
                                Last Service Mileage (km)
                            </label>

                            <input type="number"
                                   id="last-service"
                                   placeholder="e.g. 45000"
                                   min="0"
                                   max="2000000"
                                   step="1">

                        </div>

                    </div>


                    <!-- Maintenance services heading -->

                    <h2 class="services-heading">

                        <i class="fas fa-tools"></i>

                        Select Maintenance Services

                    </h2>


                    <!-- Generate all service cards -->

                    <div class="service-list">

                        <?php foreach ($services as $service): ?>

                            <label class="service-option">

                                <input
                                    type="checkbox"
                                    class="service-checkbox"
                                    value="<?= htmlspecialchars($service[0]) ?>"
                                    data-name="<?= htmlspecialchars($service[1]) ?>"
                                    data-parts="<?= $service[3] ?>"
                                    data-labour="<?= $service[4] ?>"
                                >

                                <i class="fas <?= htmlspecialchars($service[2]) ?> service-icon"></i>

                                <div class="service-info">

                                    <h4>
                                        <?= htmlspecialchars($service[1]) ?>
                                    </h4>

                                    <span>

                                        Parts:
                                        Rs. <?= number_format($service[3]) ?>

                                        |

                                        Labour:
                                        Rs. <?= number_format($service[4]) ?>

                                    </span>

                                </div>

                                <strong class="service-price">

                                    Rs. <?= number_format(
                                        $service[3] + $service[4]
                                    ) ?>

                                </strong>

                            </label>

                        <?php endforeach; ?>

                    </div>


                    <!-- Error and success messages -->

                    <div id="maintenance-error"
                         class="maintenance-error"
                         role="alert">
                    </div>


                    <!-- Calculator buttons -->

                    <div class="maintenance-actions">

                        <button type="submit"
                                class="calculate-btn">

                            <i class="fas fa-calculator"></i>

                            CALCULATE ESTIMATE

                        </button>

                        <button type="reset"
                                class="reset-btn">

                            <i class="fas fa-redo"></i>

                            RESET

                        </button>

                    </div>

                </form>

            </div>

            <!-- END OF LEFT PANEL -->


            <!-- RIGHT PANEL: Maintenance estimate -->

            <aside class="maintenance-summary">

                <h2>

                    <i class="fas fa-receipt"></i>

                    Maintenance Estimate

                </h2>


                <!-- Selected vehicle details -->

                <div class="estimate-vehicle">

                    <i class="fas fa-car"></i>

                    <h3 id="estimate-vehicle-name">
                        No Vehicle Selected
                    </h3>

                    <p id="estimate-mileage">
                        Enter your vehicle information
                    </p>

                </div>


                <!-- Selected maintenance services -->

                <div id="estimate-services"
                     class="estimate-services">

                    <p>No services calculated yet.</p>

                </div>


                <!-- Parts cost -->

                <div class="estimate-row">

                    <span>Parts Cost</span>

                    <strong id="parts-total">
                        Rs. 0
                    </strong>

                </div>


                <!-- Labour cost -->

                <div class="estimate-row">

                    <span>Labour Cost</span>

                    <strong id="labour-total">
                        Rs. 0
                    </strong>

                </div>


                <!-- Total maintenance cost -->

                <div class="estimate-total">

                    <span>TOTAL ESTIMATED COST</span>

                    <h2 id="grand-total">
                        Rs. 0
                    </h2>

                    <small>Pakistani Rupees (PKR)</small>

                </div>


                <!-- Save and print buttons -->

                <div class="estimate-buttons">

                    <button type="button"
                            id="save-estimate"
                            disabled>

                        <i class="fas fa-save"></i>

                        Save Estimate

                    </button>

                    <button type="button"
                            id="print-estimate"
                            disabled>

                        <i class="fas fa-print"></i>

                        Print Estimate

                    </button>

                </div>


                <!-- Maintenance price disclaimer -->

                <p class="estimate-disclaimer">

                    <i class="fas fa-info-circle"></i>

                    Prices are illustrative estimates.
                    Actual costs depend on vehicle specifications,
                    parts and workshop charges.

                </p>

            </aside>

            <!-- END OF RIGHT PANEL -->

        </section>

        <!-- END OF MAINTENANCE CALCULATOR -->


        <!-- =====================================
             SECTION 3: SMART RECOMMENDATIONS
        ====================================== -->

        <section class="recommendation-panel">

            <h2>

                <i class="fas fa-lightbulb"></i>

                Smart Maintenance Recommendations

            </h2>

            <div id="maintenance-recommendations">

                <p>
                    Enter your vehicle details and calculate
                    an estimate to view maintenance suggestions.
                </p>

            </div>

        </section>

        <!-- END OF SMART RECOMMENDATIONS -->


        <!-- =====================================
             SECTION 4: RECOMMENDED PRODUCTS
        ====================================== -->

        <section class="garage-products-panel">

            <!-- Recommended products heading -->

            <div class="garage-products-heading">

                <span class="garage-products-label">

                    TORQUEX PARTS STORE

                </span>

                <h2>

                    <i class="fas fa-shopping-cart"></i>

                    Recommended Parts

                </h2>

                <p>
                    Discover products related to your selected
                    maintenance services.
                </p>

            </div>


            <!-- Dynamic recommended product cards -->

            <div id="garage-recommended-products"
                 class="garage-products-grid">

                <p class="garage-empty-message">

                    Calculate a maintenance estimate to discover
                    relevant products.

                </p>

            </div>


            <!-- Add to Cart confirmation -->

            <div id="garage-cart-message"
                 class="garage-cart-message"
                 role="status">
            </div>


            <!-- Product compatibility disclaimer -->

            <p class="garage-products-disclaimer">

                <i class="fas fa-info-circle"></i>

                Product compatibility must be verified before
                purchase. Product prices may differ from
                maintenance estimates.

            </p>

        </section>

        <!-- END OF RECOMMENDED PRODUCTS -->


        <!-- =====================================
             SECTION 5: SAVED ESTIMATES
        ====================================== -->

        <section class="maintenance-history">

            <h2>

                <i class="fas fa-history"></i>

                Saved Maintenance Estimates

            </h2>

            <div id="history-list">

                <p>No saved estimates yet.</p>

            </div>

        </section>

        <!-- END OF SAVED ESTIMATES -->

        
    </main>
                            <?php include __DIR__ . '/includes/footer.php'; ?>
    <!-- END OF MAIN PAGE -->


    <!-- =====================================
         JAVASCRIPT FILES
    ====================================== -->

    <script src="js/main.js"></script>

    <script src="js/products.js"></script>

    <script src="js/maintenance.js"></script>

    <script src="js/footer.js"></script>
    <script src="js/header.js"></script>

</body>

</html>
