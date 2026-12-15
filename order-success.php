
<?php

session_start();

$order = $_SESSION['last_order'] ?? null;

if (!$order) {

    header('Location: shop.php');
    exit;

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Order Confirmed | TorqueX</title>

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

<main class="order-success-page">

    <div class="order-success-card">

        <i class="fa-solid fa-circle-check"></i>

        <h1>ORDER CONFIRMED!</h1>

        <p>
            Thank you for choosing TorqueX.
            Your demonstration order has been successfully recorded.
        </p>

        <div class="order-number">

            <span>YOUR ORDER REFERENCE</span>

            <strong>
                <?= htmlspecialchars($order['order_id']) ?>
            </strong>

        </div>

        <p>

            Order Total:

            <strong>
                Rs. <?= number_format($order['total']) ?>
            </strong>

        </p>

        <p>Payment Method: Cash on Delivery</p>

        <p>Order Status: Pending</p>

        <p>No actual payment or shipment will occur.</p>

        <a href="shop.php">

            CONTINUE SHOPPING

            <i class="fa-solid fa-arrow-right"></i>

        </a>

    </div>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>

<script src="js/main.js"></script>
<script src="js/products.js"></script>
<script src="js/header.js"></script>
<script src="js/footer.js"></script>

</body>
</html>
