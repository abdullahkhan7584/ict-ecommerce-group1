
<?php

// Only allow execution through the terminal

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Access denied.');
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/product-data.php';

try {

    if (empty($products) || !is_array($products)) {
        throw new Exception('Product catalogue is empty.');
    }

    $pdo->beginTransaction();

    // Insert categories

    $categoryStatement = $pdo->prepare("
        INSERT INTO categories (name)
        VALUES (?)
        ON DUPLICATE KEY UPDATE name = VALUES(name)
    ");

    $categoryQuery = $pdo->prepare("
        SELECT id FROM categories WHERE name = ?
    ");

    $categoryIds = [];

    foreach ($products as $product) {

        $category = $product['category'];

        if (!isset($categoryIds[$category])) {

            $categoryStatement->execute([$category]);

            $categoryQuery->execute([$category]);

            $categoryIds[$category] =
                $categoryQuery->fetchColumn();

        }

    }

    echo "Categories imported: "
        . count($categoryIds) . PHP_EOL;

    // Prepare product insertion

    $statement = $pdo->prepare("
        INSERT INTO products (
            id,
            category_id,
            name,
            brand,
            description,
            price,
            old_price,
            stock,
            rating,
            image,
            specifications
        )
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $existingProduct = $pdo->prepare("
        SELECT id FROM products WHERE id = ?
    ");

    $imported = 0;
    $skipped = 0;

    foreach ($products as $product) {

        // Avoid overwriting existing database products

        $existingProduct->execute([$product['id']]);

        if ($existingProduct->fetchColumn()) {

            echo "[SKIPPED] "
                . $product['name'] . PHP_EOL;

            $skipped++;

            continue;

        }

        $specifications = json_encode(
            $product['specifications'] ?? [],
            JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
        );

        $statement->execute([

            $product['id'],

            $categoryIds[$product['category']],

            $product['name'],

            $product['brand'] ?? '',

            $product['description'] ?? '',

            $product['price'],

            $product['old_price'] ?? null,

            $product['stock'],

            $product['rating'] ?? 0,

            $product['image'],

            $specifications

        ]);

        echo "[IMPORTED] "
            . $product['name'] . PHP_EOL;

        $imported++;

    }

    $pdo->commit();

    echo PHP_EOL;
    echo "================================" . PHP_EOL;
    echo "TORQUEX IMPORT SUCCESSFUL" . PHP_EOL;
    echo "Products imported: $imported" . PHP_EOL;
    echo "Products skipped: $skipped" . PHP_EOL;
    echo "================================" . PHP_EOL;

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    echo "Import failed: "
        . $e->getMessage() . PHP_EOL;

    exit(1);

}
