<?php
require_once __DIR__ . '/config/order_helpers.php';

$items = order_current_cart();
$totals = order_cart_totals($items);
$error = $_SESSION['checkout_error'] ?? '';
unset($_SESSION['checkout_error']);

order_header('Checkout');
?>
<section class="page-heading">
    <p class="eyebrow">Almost there</p>
    <h1>Review your order</h1>
    <p>Check your items and tell us where to deliver them.</p>
</section>

<?php if ($error !== ''): order_error_message($error); endif; ?>

<?php if (!$items): ?>
    <section class="card empty-state">
        <div class="empty-icon" aria-hidden="true">🍽</div>
        <h2>Your cart is waiting</h2>
        <p>Your cart is empty or contains item details we could not validate. Please update it before checkout.</p>
        <a class="button button-primary" href="../index.html">Browse food</a>
    </section>
<?php else: ?>
    <div class="checkout-grid">
        <section class="card">
            <div class="card-heading">
                <div><p class="eyebrow">Your selection</p><h2>Order items</h2></div>
                <span class="item-count"><?= count($items) ?> item<?= count($items) === 1 ? '' : 's' ?></span>
            </div>
            <div class="order-lines">
                <?php foreach ($items as $item): ?>
                    <article class="order-line">
                        <div class="food-icon" aria-hidden="true">🍴</div>
                        <div class="food-details">
                            <h3><?= order_escape($item['name']) ?></h3>
                            <p><?= order_escape((string) $item['quantity']) ?> × <?= order_money($item['unit_price_cents']) ?></p>
                        </div>
                        <strong><?= order_money($item['unit_price_cents'] * $item['quantity']) ?></strong>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <aside class="card summary-card">
            <p class="eyebrow">Bill details</p>
            <h2>Order summary</h2>
            <div class="summary-row"><span>Subtotal</span><strong><?= order_money($totals['subtotal_cents']) ?></strong></div>
            <div class="summary-row"><span>Delivery</span><strong><?= order_money($totals['delivery_cents']) ?></strong></div>
            <div class="summary-row summary-total"><span>Total</span><strong><?= order_money($totals['total_cents']) ?></strong></div>
            <p class="muted small">Delivery fee is a flat ₹40.00.</p>
        </aside>
    </div>

    <form class="card customer-form" action="payment.php" method="post">
        <input type="hidden" name="csrf_token" value="<?= order_escape(order_csrf_token()) ?>">
        <p class="eyebrow">Delivery information</p>
        <h2>Where should we bring it?</h2>
        <div class="form-grid">
            <label>
                <span>Your name</span>
                <input type="text" name="customer_name" maxlength="100" autocomplete="name" required
                       value="<?= order_escape($_SESSION['pending_checkout']['customer_name'] ?? '') ?>">
            </label>
            <label>
                <span>Phone number</span>
                <input type="tel" name="customer_phone" maxlength="20" autocomplete="tel" required
                       pattern="[+0-9() .-]{8,20}" title="Enter a valid phone number"
                       value="<?= order_escape($_SESSION['pending_checkout']['customer_phone'] ?? '') ?>">
            </label>
            <label class="form-full">
                <span>Delivery address</span>
                <textarea name="delivery_address" rows="3" maxlength="500" autocomplete="street-address"
                          placeholder="House number, street, area and any delivery instructions" required><?= order_escape($_SESSION['pending_checkout']['delivery_address'] ?? '') ?></textarea>
            </label>
        </div>
        <button class="button button-primary button-wide" type="submit">Continue to payment <span aria-hidden="true">→</span></button>
    </form>
<?php endif; ?>
<?php order_footer(); ?>
