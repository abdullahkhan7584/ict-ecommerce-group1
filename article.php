
<?php

require __DIR__ . '/includes/blog-data.php';

// Validate the article ID

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || !isset($articles[$id])) {

    http_response_code(404);

    $article = null;

} else {

    $article = $articles[$id];

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        <?= $article
            ? htmlspecialchars($article['title'])
            : 'Article Not Found' ?>
        | TorqueX
    </title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="css/blog.css">
    
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Rajdhani:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/header.css">
</head>

<body>

    <?php include __DIR__ . '/includes/header.php'; ?>

    <main class="blog-page">

        <article class="article-container">

            <div class="blog-breadcrumb">

                <a href="index.php">Home</a>

                <i class="fas fa-angle-right"></i>

                <a href="blog.php">Journal</a>

                <i class="fas fa-angle-right"></i>

                <span>Article</span>

            </div>

            <?php if ($article): ?>

                <span class="article-category">

                    <?= htmlspecialchars($article['category']) ?>

                </span>

                <h1>

                    <?= htmlspecialchars($article['title']) ?>

                </h1>

                <div class="blog-meta">

                    <i class="far fa-clock"></i>

                    <?= htmlspecialchars($article['time']) ?>

                    <span>| TorqueX Journal</span>

                </div>

                <img
                    class="article-cover"
                    src="assets/images/blog/<?= htmlspecialchars($article['image']) ?>"
                    alt="<?= htmlspecialchars($article['title']) ?>"
                >

                <p class="article-intro">

                    <?= htmlspecialchars($article['description']) ?>

                </p>

                <?php foreach ($article['content'] as $heading => $paragraph): ?>

                    <section class="article-content-block">

                        <h2>

                            <?= htmlspecialchars($heading) ?>

                        </h2>

                        <p>

                            <?= htmlspecialchars($paragraph) ?>

                        </p>

                    </section>

                <?php endforeach; ?>

                <div class="article-cta">

                    <h3>Take Care of Your Ride</h3>

                    <p>
                        Discover automotive products and
                        maintenance tools with TorqueX.
                    </p>

                    <a href="<?= htmlspecialchars($article['link']) ?>"
                       class="blog-button">

                        <?= htmlspecialchars($article['button']) ?>

                        <i class="fas fa-arrow-right"></i>

                    </a>

                </div>

            <?php else: ?>

                <div class="article-cta">

                    <h3>404 - Article Not Found</h3>

                    <p>
                        The requested article does not exist.
                        Please select an available article.
                    </p>

                </div>

            <?php endif; ?>

            <div class="article-back">

                <a href="blog.php" class="blog-button">

                    <i class="fas fa-arrow-left"></i>

                    BACK TO ARTICLES

                </a>

            </div>

        </article>

    </main>
                <?php include __DIR__ . '/includes/footer.php'; ?>
    <script src="js/main.js"></script>
    <script src="js/products.js"></script>
    <script src="js/footer.js"></script>
    <script src="js/header.js"></script>
</body>

</html>
