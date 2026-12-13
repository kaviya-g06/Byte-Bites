<?php
require_once __DIR__ . '/config/order_helpers.php';

$order = null;
$items = [];
$error = '';
$orderIdSource = $_SERVER['REQUEST_METHOD'] === 'POST' ? $_POST : $_GET;
$orderId = trim(order_request_string($orderIdSource, 'order_id'));
$phone = order_phone(order_request_string($_POST, 'customer_phone'));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!order_csrf_is_valid($_POST['csrf_token'] ?? null)) {
        $error = 'Your session expired. Please try the lookup again.';
    } elseif ($orderId === '' || !preg_match('/^[A-Za-z0-9-]{5,40}$/', $orderId)
        || !preg_match('/^[+0-9]{8,15}$/', $phone)) {
        $error = 'Enter a valid order ID and phone number.';
    } else {
        try {
            $pdo = order_database();
            $query = $pdo->prepare(
                'SELECT order_id, total_amount, order_status, customer_name
                 FROM orders WHERE order_id = :order_id AND customer_phone = :customer_phone'
            );
            $query->execute(['order_id' => $orderId, 'customer_phone' => $phone]);
            $order = $query->fetch();
            if ($order) {
                $itemQuery = $pdo->prepare(
                    'SELECT food_name, quantity, line_total FROM order_items WHERE order_id = :order_id'
                );
                $itemQuery->execute(['order_id' => $orderId]);
                $items = $itemQuery->fetchAll();
            } else {
                $error = 'We could not find an order matching those details.';
            }
        } catch (PDOException $exception) {
            error_log('Food order tracking error: ' . $exception->getMessage());
            $error = 'Order tracking is temporarily unavailable. Please try again shortly.';
        }
    }
}

order_header('Track your order');
?>
<section class="page-heading">
    <p class="eyebrow">Stay in the know</p>
    <h1>Track your order</h1>
    <p>Enter your order ID and the phone number used at checkout.</p>
</section>

<form class="card tracking-form" method="post" action="track_order.php">
    <input type="hidden" name="csrf_token" value="<?= order_escape(order_csrf_token()) ?>">
    <div class="form-grid">
        <label><span>Order ID</span><input type="text" name="order_id" required maxlength="40"
               value="<?= order_escape($orderId) ?>" placeholder="BB-20261212-A1B2C3D4"></label>
        <label><span>Phone number</span><input type="tel" name="customer_phone" required maxlength="20"
               pattern="[+0-9() .-]{8,20}" value="<?= order_escape(order_request_string($_POST, 'customer_phone')) ?>"></label>
    </div>
    <button class="button button-primary" type="submit">Find my order</button>
</form>

<?php if ($error !== ''): order_error_message($error); endif; ?>

<?php if ($order): ?>
    <section class="card tracking-card">
        <div class="confirmation-top">
            <div><p class="eyebrow">Order <?= order_escape($order['order_id']) ?></p><h2>Hi, <?= order_escape($order['customer_name']) ?></h2></div>
            <span class="status-badge status-<?= order_status_class($order['order_status']) ?>"><?= order_escape($order['order_status']) ?></span>
        </div>
        <ol class="status-steps">
            <?php
            $currentStep = array_search($order['order_status'], ORDER_STATUS_VALUES, true);
            foreach (ORDER_STATUS_VALUES as $step => $status):
                $stepClass = $currentStep !== false && $step <= $currentStep ? 'is-complete' : '';
            ?>
                <li class="<?= $stepClass ?>">
                    <span class="step-dot" aria-hidden="true"></span>
                    <span><?= order_escape($status) ?></span>
                </li>
            <?php endforeach; ?>
        </ol>
        <div class="order-lines compact-lines">
            <?php foreach ($items as $item): ?>
                <div class="order-line">
                    <div class="food-details"><h3><?= order_escape($item['food_name']) ?></h3><p>Quantity: <?= order_escape((string) $item['quantity']) ?></p></div>
                    <strong><?= order_money((int) round((float) $item['line_total'] * 100)) ?></strong>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="summary-row summary-total"><span>Order total</span><strong><?= order_money((int) round((float) $order['total_amount'] * 100)) ?></strong></div>
    </section>
<?php endif; ?>
<?php order_footer(); ?>
