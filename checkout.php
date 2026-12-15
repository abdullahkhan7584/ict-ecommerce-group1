<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/product-data.php';

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Checkout | TorqueX</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/checkout.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Rajdhani:wght@400;500;600;700&display=swap">

</head>

<body>

<?php include __DIR__ . '/includes/header.php'; ?>

<main class="checkout-page">

    <div class="checkout-breadcrumb">

        <a href="index.php">Home</a> /
        <a href="cart.php">Cart</a> /
        <span>Checkout</span>

    </div>

    <span class="checkout-label">TORQUEX ORDER PROCESS</span>

    <h1>COMPLETE YOUR <span>ORDER</span></h1>

    <div class="checkout-progress">

        <span><i class="fa-solid fa-circle-check"></i> Shopping Cart</span>

        <span class="current">
            <i class="fa-solid fa-location-dot"></i> Checkout
        </span>

        <span><i class="fa-solid fa-box"></i> Confirmation</span>

    </div>

    <form id="checkout-form">

        <input type="hidden"
       name="csrf_token"
       value="<?= escapeHtml(csrfToken()) ?>">

        <input type="hidden"
       name="csrf_token"
       value="<?= escapeHtml(csrfToken()) ?>">
        <div class="checkout-layout">

            <div class="checkout-information">

                <!-- Customer Information -->

                <section class="checkout-panel">

                    <h2>
                        <i class="fa-regular fa-user"></i>
                        CUSTOMER INFORMATION
                    </h2>

                    <div class="checkout-fields">

                        <div class="checkout-field">

                            <label for="first-name">First Name *</label>

                            <input type="text"
                                   id="first-name"
                                   name="first_name"
                                   maxlength="60"
                                   autocomplete="given-name"
                                   required>

                        </div>

                        <div class="checkout-field">

                            <label for="last-name">Last Name *</label>

                            <input type="text"
                                   id="last-name"
                                   name="last_name"
                                   maxlength="60"
                                   autocomplete="family-name"
                                   required>

                        </div>

                        <div class="checkout-field">

                            <label for="email">Email Address *</label>

                            <input type="email"
                                   id="email"
                                   name="email"
                                   maxlength="254"
                                   autocomplete="email"
                                   required>

                        </div>

                        <div class="checkout-field">

                            <label for="phone">Phone Number *</label>

                            <input type="tel"
                                   id="phone"
                                   name="phone"
                                   placeholder="03XXXXXXXXX"
                                   maxlength="20"
                                   autocomplete="tel"
                                   required>

                        </div>

                    </div>

                </section>

                <!-- Shipping Address -->

                <section class="checkout-panel">

                    <h2>
                        <i class="fa-solid fa-location-dot"></i>
                        SHIPPING ADDRESS
                    </h2>

                    <div class="checkout-fields">

                        <div class="checkout-field">

                            <label for="province">Province / Region *</label>

                            <select id="province" name="province" required>

                                <option value="">Select Province / Region</option>
                                <option>Punjab</option>
                                <option>Sindh</option>
                                <option>Khyber Pakhtunkhwa</option>
                                <option>Balochistan</option>
                                <option>Islamabad Capital Territory</option>
                                <option>Gilgit-Baltistan</option>
                                <option>Azad Jammu and Kashmir</option>

                            </select>

                        </div>

                        <div class="checkout-field">

                            <label for="city">City *</label>

                            <input type="text"
                                   id="city"
                                   name="city"
                                   placeholder="Enter your city"
                                   maxlength="80"
                                   required>

                        </div>

                        <div class="checkout-field full-width">

                            <label for="address">Complete Address *</label>

                            <textarea id="address"
                                      name="address"
                                      rows="3"
                                      maxlength="300"
                                      placeholder="House number, street and area"
                                      required></textarea>

                        </div>

                        <div class="checkout-field">

                            <label for="postal-code">Postal Code</label>

                            <input type="text"
                                   id="postal-code"
                                   name="postal_code"
                                   maxlength="10"
                                   autocomplete="postal-code">

                        </div>

                        <div class="checkout-field full-width">

                            <label for="notes">Order Notes (Optional)</label>

                            <textarea id="notes"
                                      name="notes"
                                      maxlength="500"
                                      rows="3"
                                      placeholder="Special delivery instructions"></textarea>

                        </div>

                    </div>

                </section>

                <!-- Payment Method -->

                <section class="checkout-panel">

                    <h2>
                        <i class="fa-solid fa-wallet"></i>
                        PAYMENT METHOD
                    </h2>

                    <label class="payment-option">

                        <input type="radio"
                               name="payment"
                               value="cod"
                               checked>

                        <i class="fa-solid fa-money-bill-wave"></i>

                        <div>

                            <strong>Cash on Delivery</strong>

                            <p>Demonstration payment method.</p>

                        </div>

                    </label>

                    <div class="payment-option unavailable">

                        <i class="fa-solid fa-credit-card"></i>

                        <div>

                            <strong>Credit / Debit Card</strong>

                            <p>Coming Soon</p>

                        </div>

                    </div>

                    <div class="payment-option unavailable">

                        <i class="fa-solid fa-mobile-screen"></i>

                        <div>

                            <strong>JazzCash / Easypaisa</strong>

                            <p>Coming Soon</p>

                        </div>

                    </div>

                </section>

            </div>

            <!-- Order Summary -->

            <aside class="checkout-panel checkout-summary">

                <h2>ORDER SUMMARY</h2>

                <div id="checkout-items"></div>

                <div class="checkout-summary-row">

                    <span>Subtotal</span>
                    <strong id="checkout-subtotal">Rs. 0</strong>

                </div>

                <div class="checkout-summary-row">

                    <span>Delivery Charges</span>
                    <strong id="checkout-delivery">Rs. 0</strong>

                </div>

                <div class="checkout-total">

                    <span>Grand Total</span>
                    <strong id="checkout-total">Rs. 0</strong>

                </div>

                <label class="checkout-agreement">

                    <input type="checkbox"
                           name="agreement"
                           value="1"
                           required>

                    I understand that this is a demonstration order.

                </label>

                <button type="submit" id="place-order">

                    <i class="fa-solid fa-lock"></i>
                    PLACE ORDER

                </button>
                
                <p id="checkout-message" role="status"></p>

                <a href="cart.php" class="back-to-cart">

                    <i class="fa-solid fa-arrow-left"></i>
                    Return to Cart

                </a>

            </aside>

        </div>

    </form>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>

<script type="application/json" id="checkout-catalogue">
<?= json_encode(
    array_values($products),
    JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
) ?>
</script>

<script src="js/main.js"></script>
<script src="js/products.js"></script>
<script src="js/header.js"></script>
<script src="js/footer.js"></script>
<script src="js/checkout.js"></script>

</body>
</html>
