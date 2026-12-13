<?php
require_once __DIR__ . '/config/order_helpers.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!order_csrf_is_valid($_POST['csrf_token'] ?? null)) {
        $_SESSION['checkout_error'] = 'Your session expired. Please review your cart and try again.';
        order_redirect('checkout.php');
    }

    $name = trim(order_request_string($_POST, 'customer_name'));
    $phone = order_phone(order_request_string($_POST, 'customer_phone'));
    $address = trim(order_request_string($_POST, 'delivery_address'));
    $items = order_current_cart();

    if (!$items) {
        $_SESSION['checkout_error'] = 'Your cart is empty or contains invalid items.';
        order_redirect('checkout.php');
    }
    if ($name === '' || strlen($name) > 100 || !preg_match('/^[+0-9]{8,15}$/', $phone)
        || strlen($address) < 10 || strlen($address) > 500) {
        $_SESSION['checkout_error'] = 'Enter a valid name, phone number and delivery address.';
        order_redirect('checkout.php');
    }

    $_SESSION['pending_checkout'] = [
        'customer_name' => $name,
        'customer_phone' => $phone,
        'delivery_address' => $address,
        'items' => $items,
        'checkout_token' => bin2hex(random_bytes(32)),
    ];
    unset($_SESSION['payment_error']);
    order_redirect('payment.php');
}

$pending = $_SESSION['pending_checkout'] ?? null;
$currentItems = order_current_cart();
if (!is_array($pending) || empty($pending['items']) || !$currentItems
    || !order_cart_matches($pending['items'], $currentItems)) {
    unset($_SESSION['pending_checkout']);
    $_SESSION['checkout_error'] = 'Your cart changed. Please review the updated items before continuing.';
    order_redirect('checkout.php');
}

$totals = order_cart_totals($pending['items']);
$paymentError = $_SESSION['payment_error'] ?? '';
unset($_SESSION['payment_error']);

order_header('Payment');
?>
<section class="page-heading">
    <p class="eyebrow">Secure checkout</p>
    <h1>Choose how to pay</h1>
    <p>Your order total is <?= order_money($totals['total_cents']) ?>.</p>
</section>

<?php if ($paymentError !== ''): order_error_message($paymentError); endif; ?>

<div class="payment-grid">
    <form class="card payment-form" action="process_order.php" method="post" id="payment-form">
        <input type="hidden" name="csrf_token" value="<?= order_escape(order_csrf_token()) ?>">
        <input type="hidden" name="checkout_token" value="<?= order_escape($pending['checkout_token']) ?>">
        <p class="eyebrow">Payment method</p>
        <h2>Select an option</h2>

        <label class="payment-option">
            <input type="radio" name="payment_method" value="Cash on Delivery" required>
            <span class="payment-symbol" aria-hidden="true">💵</span>
            <span class="payment-copy"><strong>Cash on Delivery</strong><small>Pay when your order arrives</small></span>
            <span class="radio-indicator"></span>
        </label>
        <label class="payment-option">
            <input type="radio" name="payment_method" value="Demo UPI" required>
            <span class="payment-symbol" aria-hidden="true">📱</span>
            <span class="payment-copy"><strong>Demo UPI</strong><small>Simulated payment — no UPI PIN needed</small></span>
            <span class="radio-indicator"></span>
        </label>
        <label class="payment-option">
            <input type="radio" name="payment_method" value="Demo Card" required>
            <span class="payment-symbol" aria-hidden="true">💳</span>
            <span class="payment-copy"><strong>Demo Card</strong><small>Simulated payment — never enter card details</small></span>
            <span class="radio-indicator"></span>
        </label>

        <fieldset class="demo-result" id="demo-result">
            <legend>Demo result</legend>
            <label><input type="radio" name="demo_result" value="success" checked> Simulate success</label>
            <label><input type="radio" name="demo_result" value="failure"> Simulate failure</label>
            <p class="muted small">This is a demo only. Never enter card numbers, CVV or a UPI PIN.</p>
        </fieldset>

        <button class="button button-primary button-wide" type="submit">Place order · <?= order_money($totals['total_cents']) ?></button>
        <a class="back-link" href="checkout.php">← Back to delivery details</a>
    </form>

    <aside class="card summary-card">
        <p class="eyebrow">Delivering to</p>
        <h2><?= order_escape($pending['customer_name']) ?></h2>
        <p><?= order_escape($pending['delivery_address']) ?></p>
        <p class="muted"><?= order_escape($pending['customer_phone']) ?></p>
        <hr>
        <div class="summary-row"><span>Subtotal</span><strong><?= order_money($totals['subtotal_cents']) ?></strong></div>
        <div class="summary-row"><span>Delivery</span><strong><?= order_money($totals['delivery_cents']) ?></strong></div>
        <div class="summary-row summary-total"><span>Payable</span><strong><?= order_money($totals['total_cents']) ?></strong></div>
    </aside>
</div>
<?php order_footer(); ?>
