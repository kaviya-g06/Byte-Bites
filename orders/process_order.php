<?php
require_once __DIR__ . '/config/order_helpers.php';

function order_process_error(string $message): void
{
    $_SESSION['payment_error'] = $message;
    order_redirect('payment.php');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !order_csrf_is_valid($_POST['csrf_token'] ?? null)) {
    order_process_error('Your session expired. Please try placing your order again.');
}

$pending = $_SESSION['pending_checkout'] ?? null;
$checkoutToken = order_request_string($_POST, 'checkout_token');
$method = order_request_string($_POST, 'payment_method');
$demoResult = order_request_string($_POST, 'demo_result');

if (!is_array($pending) || empty($pending['checkout_token'])
    || !hash_equals($pending['checkout_token'], $checkoutToken)) {
    order_process_error('Checkout expired. Please review your cart and try again.');
}
if (!in_array($method, ['Cash on Delivery', 'Demo UPI', 'Demo Card'], true)) {
    order_process_error('Choose a valid payment method.');
}
if (in_array($method, ['Demo UPI', 'Demo Card'], true) && !in_array($demoResult, ['success', 'failure'], true)) {
    order_process_error('Choose a valid demo payment result.');
}
if (in_array($method, ['Demo UPI', 'Demo Card'], true) && $demoResult === 'failure') {
    order_process_error('Demo payment failed. Your cart is unchanged; choose another option or retry.');
}

$currentItems = order_current_cart();
if (!$currentItems || !order_cart_matches($pending['items'] ?? [], $currentItems)) {
    unset($_SESSION['pending_checkout']);
    $_SESSION['checkout_error'] = 'Your cart changed. Please review the updated items before placing your order.';
    order_redirect('checkout.php');
}

$totals = order_cart_totals($pending['items']);
$paymentStatus = $method === 'Cash on Delivery' ? 'Pending' : 'Paid';
$pdo = null;

try {
    $pdo = order_database();
    $pdo->beginTransaction();

    $existing = $pdo->prepare('SELECT order_id FROM orders WHERE checkout_token = :checkout_token');
    $existing->execute(['checkout_token' => $checkoutToken]);
    $existingOrder = $existing->fetchColumn();
    if ($existingOrder !== false) {
        $pdo->commit();
        $_SESSION['last_order_id'] = $existingOrder;
        $_SESSION['last_order_phone'] = $pending['customer_phone'];
        order_redirect('order_success.php?order_id=' . rawurlencode((string) $existingOrder));
    }

    $orderId = 'BB-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(4)));
    $insertOrder = $pdo->prepare(
        'INSERT INTO orders
            (order_id, checkout_token, customer_name, customer_phone, delivery_address,
             subtotal, delivery_charge, total_amount, order_status)
         VALUES
            (:order_id, :checkout_token, :customer_name, :customer_phone, :delivery_address,
             :subtotal, :delivery_charge, :total_amount, :order_status)'
    );
    $insertOrder->execute([
        'order_id' => $orderId,
        'checkout_token' => $checkoutToken,
        'customer_name' => $pending['customer_name'],
        'customer_phone' => $pending['customer_phone'],
        'delivery_address' => $pending['delivery_address'],
        'subtotal' => number_format($totals['subtotal_cents'] / 100, 2, '.', ''),
        'delivery_charge' => number_format($totals['delivery_cents'] / 100, 2, '.', ''),
        'total_amount' => number_format($totals['total_cents'] / 100, 2, '.', ''),
        'order_status' => 'Order Placed',
    ]);

    $insertItem = $pdo->prepare(
        'INSERT INTO order_items (order_id, food_id, food_name, quantity, unit_price, line_total)
         VALUES (:order_id, :food_id, :food_name, :quantity, :unit_price, :line_total)'
    );
    foreach ($pending['items'] as $item) {
        $insertItem->execute([
            'order_id' => $orderId,
            'food_id' => $item['food_id'],
            'food_name' => $item['name'],
            'quantity' => $item['quantity'],
            'unit_price' => number_format($item['unit_price_cents'] / 100, 2, '.', ''),
            'line_total' => number_format($item['unit_price_cents'] * $item['quantity'] / 100, 2, '.', ''),
        ]);
    }

    $insertPayment = $pdo->prepare(
        'INSERT INTO payments (order_id, payment_method, payment_status)
         VALUES (:order_id, :payment_method, :payment_status)'
    );
    $insertPayment->execute([
        'order_id' => $orderId,
        'payment_method' => $method,
        'payment_status' => $paymentStatus,
    ]);

    $pdo->commit();
} catch (PDOException $exception) {
    if ($pdo instanceof PDO && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Food order database error: ' . $exception->getMessage());
    order_process_error('We could not save your order right now. Your cart is still available; please try again.');
}

unset($_SESSION['cart'], $_SESSION['cart_items'], $_SESSION['pending_checkout']);
$_SESSION['last_order_id'] = $orderId;
$_SESSION['last_order_phone'] = $pending['customer_phone'];
$_SESSION['order_csrf_token'] = bin2hex(random_bytes(32));
order_redirect('order_success.php?order_id=' . rawurlencode($orderId));
