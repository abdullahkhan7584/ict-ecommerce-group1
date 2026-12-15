
<?php

require_once __DIR__ . '/../includes/auth.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function orderResponse($success, $message, $status = 200, $extra = []) {

    http_response_code($status);

    echo json_encode(array_merge([
        'success' => $success,
        'message' => $message
    ], $extra));

    exit;

}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    orderResponse(false, 'Invalid request.', 405);

}

$data = json_decode(file_get_contents('php://input'), true);

if (!is_array($data)) {

    orderResponse(false, 'Invalid order data.', 400);

}

if (!verifyCsrf($data['csrf_token'] ?? '')) {

    orderResponse(false, 'Invalid session. Refresh checkout.', 403);

}

require_once __DIR__ . '/../config/database.php';

// Customer information

function readField($data, $key) {

    $value = $data[$key] ?? '';

    return is_string($value) ? trim($value) : '';

}

$firstName = readField($data, 'first_name');
$lastName = readField($data, 'last_name');
$email = strtolower(readField($data, 'email'));
$phone = readField($data, 'phone');
$province = readField($data, 'province');
$city = readField($data, 'city');
$address = readField($data, 'address');
$postalCode = readField($data, 'postal_code');
$notes = readField($data, 'notes');

$cart = $data['cart'] ?? [];

$userId = $_SESSION['user_id'] ?? null;

// Validate customer information

if (
    $firstName === '' ||
    $lastName === '' ||
    $province === '' ||
    $city === '' ||
    $address === ''
) {

    orderResponse(false, 'Complete all required fields.', 400);

}

if (
    strlen($firstName) > 60 ||
    strlen($lastName) > 60 ||
    strlen($email) > 254 ||
    strlen($province) > 80 ||
    strlen($city) > 80 ||
    strlen($address) > 1000 ||
    strlen($postalCode) > 10 ||
    strlen($notes) > 1000
) {

    orderResponse(false, 'One or more fields are too long.', 400);

}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    orderResponse(false, 'Invalid email address.', 400);

}

if (!preg_match('/^(03[0-9]{9}|\+923[0-9]{9})$/', $phone)) {

    orderResponse(false, 'Invalid Pakistani mobile number.', 400);

}

if (!is_array($cart) || empty($cart) || count($cart) > 100) {

    orderResponse(false, 'Invalid or empty shopping cart.', 400);

}

// Combine duplicate product IDs

$requestedProducts = [];

foreach ($cart as $item) {

    if (!is_array($item)) {
        orderResponse(false, 'Invalid cart item.', 400);
    }

    $id = filter_var(
        $item['id'] ?? null,
        FILTER_VALIDATE_INT
    );

    $quantity = filter_var(
        $item['quantity'] ?? null,
        FILTER_VALIDATE_INT
    );

    if (!$id || $id < 1 ||
        !$quantity || $quantity < 1 || $quantity > 100) {

        orderResponse(false, 'Invalid product or quantity.', 400);

    }

    $requestedProducts[$id] =
        ($requestedProducts[$id] ?? 0) + $quantity;

    if ($requestedProducts[$id] > 100) {

        orderResponse(false, 'Quantity limit exceeded.', 400);

    }

}

ksort($requestedProducts);

try {

    $pdo->beginTransaction();

    $subtotal = 0;
    $verifiedItems = [];

    // Retrieve actual database prices and lock stock rows

    $productQuery = $pdo->prepare("
        SELECT id, name, price, stock
        FROM products
        WHERE id = ?
        FOR UPDATE
    ");

    foreach ($requestedProducts as $id => $quantity) {

        $productQuery->execute([$id]);

        $product = $productQuery->fetch();

        if (!$product) {

            throw new DomainException('Product no longer available.');

        }

        if ($product['stock'] < $quantity) {

            throw new DomainException(
                'Insufficient stock for ' . $product['name']
            );

        }

        // Calculate in paisa to avoid floating-point errors

        $price = (int) round($product['price'] * 100);
        $itemTotal = $price * $quantity;

        $subtotal += $itemTotal;

        $verifiedItems[] = [
            'id' => $product['id'],
            'name' => $product['name'],
            'price' => $price,
            'quantity' => $quantity,
            'total' => $itemTotal
        ];

    }

    // Delivery charges

    $delivery = $subtotal >= 1500000 ? 0 : 35000;

    $total = $subtotal + $delivery;

    $reference = 'TX-' .
        date('Ymd') . '-' .
        strtoupper(bin2hex(random_bytes(6)));

    // Save main order

    $orderQuery = $pdo->prepare("
        INSERT INTO orders (
            order_reference,
            user_id,
            first_name,
            last_name,
            email,
            phone,
            province,
            city,
            address,
            postal_code,
            notes,
            subtotal,
            delivery,
            total,
            payment_method,
            status
        )
        VALUES (
            ?, ?, ?, ?, ?, ?, ?, ?,
            ?, ?, ?, ?, ?, ?,
            'Cash on Delivery', 'Pending'
        )
    ");

    $orderQuery->execute([
        $reference,
        $userId,
        $firstName,
        $lastName,
        $email,
        $phone,
        $province,
        $city,
        $address,
        $postalCode,
        $notes,
        $subtotal / 100,
        $delivery / 100,
        $total / 100
    ]);

    $orderId = $pdo->lastInsertId();

    // Save individual order items

    $itemQuery = $pdo->prepare("
        INSERT INTO order_items (
            order_id,
            product_id,
            product_name,
            quantity,
            price,
            total
        )
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    // Update product inventory

    $stockQuery = $pdo->prepare("
        UPDATE products
        SET stock = stock - ?
        WHERE id = ? AND stock >= ?
    ");

    foreach ($verifiedItems as $item) {

        $itemQuery->execute([
            $orderId,
            $item['id'],
            $item['name'],
            $item['quantity'],
            $item['price'] / 100,
            $item['total'] / 100
        ]);

        $stockQuery->execute([
            $item['quantity'],
            $item['id'],
            $item['quantity']
        ]);

        if ($stockQuery->rowCount() !== 1) {

            throw new DomainException('Product stock changed.');

        }

    }

    $pdo->commit();

    orderResponse(true, 'Order placed successfully!', 201, [
        'order_reference' => $reference,
        'subtotal' => $subtotal / 100,
        'delivery' => $delivery / 100,
        'total' => $total / 100
    ]);

} catch (DomainException $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    orderResponse(false, $e->getMessage(), 409);

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($e->getMessage());

    orderResponse(false, 'Unable to place order.', 500);

}
