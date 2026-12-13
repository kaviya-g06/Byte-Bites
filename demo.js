'use strict';

const products = [
    { id: 'masala-dosa', name: 'Masala Dosa', description: 'Crispy dosa filled with spiced potato, served with chutney.', price: 12000 },
    { id: 'paneer-wrap', name: 'Paneer Wrap', description: 'Grilled paneer, fresh vegetables and mint yoghurt.', price: 16000 },
    { id: 'veg-biryani', name: 'Veg Biryani', description: 'Fragrant rice with vegetables and aromatic spices.', price: 18000 },
    { id: 'gulab-jamun', name: 'Gulab Jamun', description: 'Two soft, syrup-soaked sweets for dessert.', price: 7000 }
];

const deliveryFee = 4000;
const cart = new Map();
const customerForm = document.getElementById('customer-form');
const paymentForm = document.getElementById('payment-form');
const demoResult = document.getElementById('demo-result');
const paymentError = document.getElementById('payment-error');
let customerDetails = null;

function formatMoney(paise) {
    return new Intl.NumberFormat('en-IN', {
        style: 'currency',
        currency: 'INR',
        minimumFractionDigits: 2
    }).format(paise / 100);
}

function getTotals() {
    let subtotal = 0;
    cart.forEach(function (quantity, id) {
        const product = products.find(function (item) { return item.id === id; });
        if (product) subtotal += product.price * quantity;
    });
    const delivery = cart.size > 0 ? deliveryFee : 0;
    return { subtotal: subtotal, delivery: delivery, total: subtotal + delivery };
}

function showView(viewId) {
    document.querySelectorAll('.demo-view').forEach(function (view) {
        view.hidden = view.id !== viewId;
    });
    document.querySelectorAll('.demo-navigation [data-view]').forEach(function (button) {
        if (button.dataset.view === viewId) {
            button.setAttribute('aria-current', 'page');
        } else {
            button.removeAttribute('aria-current');
        }
    });
    window.scrollTo(0, 0);
}

function makeElement(tag, className, text) {
    const element = document.createElement(tag);
    if (className) element.className = className;
    if (text !== undefined) element.textContent = text;
    return element;
}

function renderMenu() {
    const menu = document.getElementById('menu-list');
    products.forEach(function (product) {
        const card = makeElement('article', 'card demo-item');
        card.appendChild(makeElement('h2', '', product.name));
        card.appendChild(makeElement('p', '', product.description));
        const footer = makeElement('div', 'demo-item-footer');
        footer.appendChild(makeElement('strong', '', formatMoney(product.price)));
        const button = makeElement('button', 'button button-primary', 'Add to cart');
        button.type = 'button';
        button.dataset.addProduct = product.id;
        footer.appendChild(button);
        card.appendChild(footer);
        menu.appendChild(card);
    });
}

function renderCart() {
    const lines = document.getElementById('cart-lines');
    lines.replaceChildren();
    document.getElementById('cart-count').textContent = String(
        Array.from(cart.values()).reduce(function (sum, quantity) { return sum + quantity; }, 0)
    );
    document.getElementById('checkout-button').disabled = cart.size === 0;

    if (cart.size === 0) {
        lines.appendChild(makeElement('p', 'muted', 'Your cart is empty. Add a dish from the menu to get started.'));
    }

    cart.forEach(function (quantity, id) {
        const product = products.find(function (item) { return item.id === id; });
        if (!product) return;

        const row = makeElement('article', 'order-line');
        const details = makeElement('div', 'food-details');
        details.appendChild(makeElement('h3', '', product.name));
        details.appendChild(makeElement('p', '', formatMoney(product.price) + ' each'));
        row.appendChild(details);

        const controls = makeElement('div', 'quantity-control');
        const decrement = makeElement('button', '', '−');
        decrement.type = 'button';
        decrement.setAttribute('aria-label', 'Remove one ' + product.name);
        decrement.dataset.changeQuantity = id;
        decrement.dataset.amount = '-1';
        const quantityLabel = makeElement('span', '', String(quantity));
        const increment = makeElement('button', '', '+');
        increment.type = 'button';
        increment.setAttribute('aria-label', 'Add one ' + product.name);
        increment.dataset.changeQuantity = id;
        increment.dataset.amount = '1';
        controls.append(decrement, quantityLabel, increment);
        row.appendChild(controls);
        row.appendChild(makeElement('strong', '', formatMoney(product.price * quantity)));
        lines.appendChild(row);
    });

    const totals = getTotals();
    document.getElementById('cart-subtotal').textContent = formatMoney(totals.subtotal);
    document.getElementById('cart-delivery').textContent = formatMoney(totals.delivery);
    document.getElementById('cart-total').textContent = formatMoney(totals.total);
}

function updateDemoPaymentOptions() {
    const selected = paymentForm.querySelector('input[name="payment_method"]:checked');
    const isDemo = Boolean(selected && selected.value !== 'Cash on Delivery');
    demoResult.hidden = !isDemo;
    demoResult.querySelectorAll('input').forEach(function (input) {
        input.disabled = !isDemo;
    });
}

function createOrderId() {
    const date = new Date();
    const day = date.getFullYear().toString()
        + String(date.getMonth() + 1).padStart(2, '0')
        + String(date.getDate()).padStart(2, '0');
    const suffix = Math.random().toString(36).slice(2, 8).toUpperCase();
    return 'BB-' + day + '-' + suffix;
}

function finishDemoOrder(paymentMethod) {
    const totals = getTotals();
    const orderId = createOrderId();
    document.getElementById('success-order-id').textContent = orderId;
    document.getElementById('success-total').textContent = formatMoney(totals.total);
    document.getElementById('success-method').textContent = paymentMethod;
    document.getElementById('success-payment-status').textContent =
        paymentMethod === 'Cash on Delivery' ? 'Pending (demo)' : 'Paid (simulated)';

    const successItems = document.getElementById('success-items');
    successItems.replaceChildren();
    cart.forEach(function (quantity, id) {
        const product = products.find(function (item) { return item.id === id; });
        if (!product) return;
        const row = makeElement('div', 'order-line');
        const details = makeElement('div', 'food-details');
        details.appendChild(makeElement('h3', '', product.name));
        details.appendChild(makeElement('p', '', String(quantity) + ' × ' + formatMoney(product.price)));
        row.append(details, makeElement('strong', '', formatMoney(product.price * quantity)));
        successItems.appendChild(row);
    });

    cart.clear();
    customerDetails = null;
    customerForm.reset();
    paymentForm.reset();
    updateDemoPaymentOptions();
    renderCart();
    showView('success-view');
}

document.getElementById('menu-list').addEventListener('click', function (event) {
    const button = event.target.closest('[data-add-product]');
    if (!button) return;
    const id = button.dataset.addProduct;
    const quantity = cart.get(id) || 0;
    if (quantity < 99) cart.set(id, quantity + 1);
    renderCart();
    button.textContent = 'Added';
    window.setTimeout(function () { button.textContent = 'Add to cart'; }, 900);
});

document.getElementById('cart-lines').addEventListener('click', function (event) {
    const button = event.target.closest('[data-change-quantity]');
    if (!button) return;
    const id = button.dataset.changeQuantity;
    const quantity = (cart.get(id) || 0) + Number(button.dataset.amount);
    if (quantity <= 0) cart.delete(id);
    else if (quantity <= 99) cart.set(id, quantity);
    renderCart();
});

document.querySelectorAll('[data-view]').forEach(function (button) {
    button.addEventListener('click', function () {
        if (button.dataset.view === 'checkout-view' && cart.size === 0) return;
        showView(button.dataset.view);
    });
});

document.getElementById('checkout-button').addEventListener('click', function () {
    if (cart.size > 0) showView('checkout-view');
});

customerForm.addEventListener('submit', function (event) {
    event.preventDefault();
    if (!customerForm.reportValidity() || cart.size === 0) return;
    customerDetails = Object.fromEntries(new FormData(customerForm).entries());
    document.getElementById('payment-total').textContent = 'Order total: ' + formatMoney(getTotals().total);
    showView('payment-view');
});

paymentForm.querySelectorAll('input[name="payment_method"]').forEach(function (input) {
    input.addEventListener('change', updateDemoPaymentOptions);
});

paymentForm.addEventListener('submit', function (event) {
    event.preventDefault();
    if (!paymentForm.reportValidity() || !customerDetails || cart.size === 0) return;
    const method = paymentForm.querySelector('input[name="payment_method"]:checked').value;
    const result = paymentForm.querySelector('input[name="demo_result"]:checked');

    if (method !== 'Cash on Delivery' && result && result.value === 'failure') {
        paymentError.textContent = 'Simulated payment failed. Your demo cart is unchanged; choose success or try again.';
        paymentError.hidden = false;
        return;
    }

    paymentError.hidden = true;
    finishDemoOrder(method);
});

paymentForm.addEventListener('change', function () {
    paymentError.hidden = true;
});

document.getElementById('new-order-button').addEventListener('click', function () {
    showView('menu-view');
});

renderMenu();
renderCart();
updateDemoPaymentOptions();
