<?php
declare(strict_types=1);

require_once __DIR__ . '/database.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.use_strict_mode', '1');
    session_start();
}

const ORDER_DELIVERY_CHARGE_CENTS = 4000;
const ORDER_STATUS_VALUES = [
    'Order Placed',
    'Confirmed',
    'Preparing',
    'Out for Delivery',
    'Delivered',
];

function order_escape($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function order_csrf_token(): string
{
    if (empty($_SESSION['order_csrf_token'])) {
        $_SESSION['order_csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['order_csrf_token'];
}

function order_csrf_is_valid($token): bool
{
    return is_string($token)
        && isset($_SESSION['order_csrf_token'])
        && hash_equals($_SESSION['order_csrf_token'], $token);
}

function order_request_string(array $source, string $key): string
{
    return isset($source[$key]) && is_string($source[$key]) ? $source[$key] : '';
}

function order_current_cart(): array
{
    $cart = !empty($_SESSION['cart']) ? $_SESSION['cart'] : ($_SESSION['cart_items'] ?? []);
    if (!is_array($cart)) {
        return [];
    }
    if (isset($cart['items']) && is_array($cart['items'])) {
        $cart = $cart['items'];
    }

    if (!is_array($cart) || count($cart) > 100) {
        return [];
    }

    $items = [];
    foreach ($cart as $key => $rawItem) {
        if (!is_array($rawItem)) {
            return [];
        }

        $rawName = $rawItem['food_name'] ?? $rawItem['name'] ?? $rawItem['title'] ?? '';
        $price = $rawItem['price'] ?? $rawItem['unit_price'] ?? null;
        $quantity = $rawItem['quantity'] ?? $rawItem['qty'] ?? null;
        $foodId = $rawItem['food_id'] ?? $rawItem['product_id'] ?? $rawItem['id'] ?? $key;

        if (!is_string($rawName) || !is_numeric($price) || !is_numeric($quantity)
            || ($foodId !== null && !is_string($foodId) && !is_int($foodId))) {
            return [];
        }
        $name = trim($rawName);
        if ($name === '' || strlen($name) > 180) {
            return [];
        }

        $priceValue = (float) $price;
        $quantityValue = (float) $quantity;
        if (!is_finite($priceValue) || $priceValue <= 0 || $priceValue > 999999
            || (int) round($priceValue * 100) < 1
            || floor($quantityValue) !== $quantityValue || $quantityValue < 1 || $quantityValue > 99) {
            return [];
        }

        $id = filter_var($foodId, FILTER_VALIDATE_INT);
        $items[] = [
            'food_id' => $id !== false && $id > 0 ? $id : null,
            'name' => $name,
            'quantity' => (int) $quantityValue,
            'unit_price_cents' => (int) round($priceValue * 100),
        ];
    }

    return $items;
}

function order_cart_totals(array $items): array
{
    $subtotal = 0;
    foreach ($items as $item) {
        $subtotal += $item['unit_price_cents'] * $item['quantity'];
    }

    $delivery = $items ? ORDER_DELIVERY_CHARGE_CENTS : 0;
    return [
        'subtotal_cents' => $subtotal,
        'delivery_cents' => $delivery,
        'total_cents' => $subtotal + $delivery,
    ];
}

function order_money(int $cents): string
{
    return '₹' . number_format($cents / 100, 2);
}

function order_phone(string $phone): string
{
    return preg_replace('/[\s().-]+/', '', trim($phone));
}

function order_cart_matches(array $snapshot, array $current): bool
{
    $shape = static function (array $items): array {
        return array_map(static function (array $item): array {
            return [
                $item['food_id'],
                $item['name'],
                $item['quantity'],
                $item['unit_price_cents'],
            ];
        }, $items);
    };

    return $shape($snapshot) === $shape($current);
}

function order_redirect(string $location): void
{
    header('Location: ' . $location);
    exit;
}

function order_header(string $title): void
{
    ?><!doctype html>
    <html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?= order_escape($title) ?> | Byte Bites</title>
        <link rel="stylesheet" href="assets/css/order.css">
    </head>
    <body>
    <header class="site-header">
        <a class="brand" href="../index.html"><span class="brand-mark">B</span> Byte Bites</a>
        <span class="header-caption">Fresh food, delivered</span>
    </header>
    <main class="page-shell">
    <?php
}

function order_footer(): void
{
    ?>
    </main>
    <footer class="site-footer">Byte Bites <span aria-hidden="true">·</span> Your order, made easy</footer>
    <script src="assets/js/order.js" defer></script>
    </body>
    </html>
    <?php
}

function order_error_message(string $message): void
{
    ?>
    <div class="notice notice-error" role="alert"><?= order_escape($message) ?></div>
    <?php
}

function order_status_class(string $status): string
{
    return strtolower(str_replace(' ', '-', $status));
}
