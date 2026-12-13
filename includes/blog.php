
<?php require __DIR__ . '/blog-data.php'; ?>

<section class="blog-section" id="blog">

    <div class="blog-heading">

        <span class="blog-label">
            THE TORQUEX JOURNAL
        </span>

        <h2>
            AUTOMOTIVE <span>INSIGHTS</span>
        </h2>

        <p>
            Maintenance guides, automotive knowledge
            and performance insights.
        </p>

    </div>

    <div class="blog-grid">

        <?php foreach ($articles as $id => $article): ?>

            <article class="blog-card">

                <div class="blog-image">

                    <img
                        src="assets/images/blog/<?= htmlspecialchars($article['image']) ?>"
                        alt="<?= htmlspecialchars($article['title']) ?>"
                        loading="lazy"
                    >

                    <span class="blog-category">

                        <?= htmlspecialchars($article['category']) ?>

                    </span>

                </div>

                <div class="blog-card-content">

                    <div class="blog-meta">

                        <i class="far fa-clock"></i>

                        <?= htmlspecialchars($article['time']) ?>

                    </div>

                    <h3>
                        <?= htmlspecialchars($article['title']) ?>
                    </h3>

                    <p>
                        <?= htmlspecialchars($article['description']) ?>
                    </p>

                    <a href="article.php?id=<?= $id ?>"
                       class="blog-read-link">

                        READ ARTICLE

                        <i class="fas fa-arrow-right"></i>

                    </a>

                </div>

            </article>

        <?php endforeach; ?>

    </div>

    <?php if (empty($isBlogPage)): ?>

        <div class="blog-view-all">

            <a href="blog.php" class="blog-button">

                VIEW ALL ARTICLES

                <i class="fas fa-arrow-right"></i>

            </a>

        </div>

    <?php endif; ?>

</section>
