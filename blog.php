
<?php

$isBlogPage = true;

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Automotive Journal | TorqueX</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="css/blog.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/header.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Rajdhani:wght@400;500;600;700&display=swap">

</head>

<body>

    <?php include __DIR__ . '/includes/header.php'; ?>

    <main class="blog-page">

        <section class="blog-page-hero">

            <div class="blog-breadcrumb">

                <a href="index.php">Home</a>

                <i class="fas fa-angle-right"></i>

                <span>Automotive Journal</span>

            </div>

            <h1>
                TORQUEX <span>JOURNAL</span>
            </h1>

            <p>
                Explore automotive maintenance guides,
                performance knowledge and vehicle safety tips.
            </p>

        </section>

        <?php include __DIR__ . '/includes/blog.php'; ?>

    </main>
    <?php include __DIR__ . '/includes/footer.php'; ?>
    <script src="js/main.js"></script>
    <script src="js/products.js"></script>
    <script src="js/footer.js"></script>
    <script src="js/header.js"></script>

</body>

</html>
