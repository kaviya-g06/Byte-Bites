<?php
require_once __DIR__ . '/config/order_helpers.php';

$orderId = (string) ($_GET['order_id'] ?? '');
if ($orderId === '' || !isset($_SESSION['last_order_id'])
    || !hash_equals((string) $_SESSION['last_order_id'], $orderId)) {
    order_header('Order not found');
    ?>
    <section class="card empty-state">
        <h1>Order not available</h1>
        <p>Place an order or use order tracking with your order ID and phone number.</p>
        <a class="button button-primary" href="checkout.php">Go to checkout</a>
        <a class="back-link" href="track_order.php">Track an existing order</a>
    </section>
    <?php
    order_footer();
    exit;
}

try {
    $pdo = order_database();
    $query = $pdo->prepare(
        'SELECT o.order_id, o.total_amount, o.order_status, o.customer_name,
                p.payment_method, p.payment_status
         FROM orders o JOIN payments p ON p.order_id = o.order_id
         WHERE o.order_id = :order_id AND o.customer_phone = :customer_phone'
    );
    $query->execute([
        'order_id' => $orderId,
        'customer_phone' => $_SESSION['last_order_phone'] ?? '',
    ]);
    $order = $query->fetch();
    if (!$order) {
        order_header('Order confirmation');
        order_error_message('We could not find this order. Please track it using your order ID and phone number.');
        ?><a class="button button-secondary" href="track_order.php">Track your order</a><?php
        order_footer();
        exit;
    }
    $itemQuery = $pdo->prepare(
        'SELECT food_name, quantity, unit_price, line_total FROM order_items WHERE order_id = :order_id'
    );
    $itemQuery->execute(['order_id' => $orderId]);
    $items = $itemQuery->fetchAll();
} catch (PDOException $exception) {
    error_log('Food order confirmation error: ' . $exception->getMessage());
    order_header('Order confirmation');
    order_error_message('Your order may have been placed, but we could not load its details. Please try order tracking.');
    ?><a class="button button-secondary" href="track_order.php">Track your order</a><?php
    order_footer();
    exit;
}

order_header('Order confirmed');
?>
<section class="success-banner">
    <div class="success-check" aria-hidden="true">✓</div>
    <p class="eyebrow">Thank you, <?= order_escape($order['customer_name']) ?></p>
    <h1>Your order is in!</h1>
    <p>We’ve received your order and will keep you updated.</p>
</section>

<section class="card confirmation-card">
    <div class="confirmation-top">
        <div><p class="eyebrow">Order ID</p><h2><?= order_escape($order['order_id']) ?></h2></div>
        <span class="status-badge status-<?= order_status_class($order['order_status']) ?>"><?= order_escape($order['order_status']) ?></span>
    </div>
    <div class="order-lines compact-lines">
        <?php foreach ($items as $item): ?>
            <div class="order-line">
                <div class="food-details"><h3><?= order_escape($item['food_name']) ?></h3>
                    <p><?= order_escape((string) $item['quantity']) ?> × <?= order_money((int) round((float) $item['unit_price'] * 100)) ?></p></div>
                <strong><?= order_money((int) round((float) $item['line_total'] * 100)) ?></strong>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="confirmation-details">
        <div><span class="muted">Total amount</span><strong><?= order_money((int) round((float) $order['total_amount'] * 100)) ?></strong></div>
        <div><span class="muted">Payment method</span><strong><?= order_escape($order['payment_method']) ?></strong></div>
        <div><span class="muted">Payment status</span><strong><?= order_escape($order['payment_status']) ?></strong></div>
    </div>
    <a class="button button-primary button-wide" href="track_order.php?order_id=<?= rawurlencode($orderId) ?>">Track this order</a>
</section>
<?php order_footer(); ?>
