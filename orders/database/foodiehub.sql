git statusCREATE DATABASE IF NOT EXISTS foodiehub
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE foodiehub;

CREATE TABLE IF NOT EXISTS orders (
    order_id VARCHAR(40) NOT NULL,
    checkout_token CHAR(64) NOT NULL,
    customer_name VARCHAR(100) NOT NULL,
    customer_phone VARCHAR(20) NOT NULL,
    delivery_address VARCHAR(500) NOT NULL,
    subtotal DECIMAL(12, 2) NOT NULL,
    delivery_charge DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
    total_amount DECIMAL(12, 2) NOT NULL,
    order_status ENUM(
        'Order Placed',
        'Confirmed',
        'Preparing',
        'Out for Delivery',
        'Delivered'
    ) NOT NULL DEFAULT 'Order Placed',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (order_id),
    UNIQUE KEY uq_orders_checkout_token (checkout_token),
    KEY idx_orders_customer_phone (customer_phone),
    KEY idx_orders_status (order_status)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS order_items (
    order_item_id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    order_id VARCHAR(40) NOT NULL,
    food_id BIGINT UNSIGNED NULL,
    food_name VARCHAR(180) NOT NULL,
    quantity TINYINT UNSIGNED NOT NULL,
    unit_price DECIMAL(12, 2) NOT NULL,
    line_total DECIMAL(12, 2) NOT NULL,
    PRIMARY KEY (order_item_id),
    KEY idx_order_items_order_id (order_id),
    CONSTRAINT fk_order_items_order
        FOREIGN KEY (order_id) REFERENCES orders (order_id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS payments (
    payment_id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    order_id VARCHAR(40) NOT NULL,
    payment_method ENUM('Cash on Delivery', 'Demo UPI', 'Demo Card') NOT NULL,
    payment_status ENUM('Pending', 'Paid', 'Failed') NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (payment_id),
    UNIQUE KEY uq_payments_order_id (order_id),
    CONSTRAINT fk_payments_order
        FOREIGN KEY (order_id) REFERENCES orders (order_id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Sample orders for development and order-tracking demos.
-- Seed records are removed and re-created when this script is imported again.
DELETE FROM order_items
WHERE order_id IN (
    'BB-DEMO-20261201-001',
    'BB-DEMO-20261202-002',
    'BB-DEMO-20261203-003',
    'BB-DEMO-20261204-004',
    'BB-DEMO-20261205-005',
    'BB-DEMO-20261206-006'
);
DELETE FROM payments
WHERE order_id IN (
    'BB-DEMO-20261201-001',
    'BB-DEMO-20261202-002',
    'BB-DEMO-20261203-003',
    'BB-DEMO-20261204-004',
    'BB-DEMO-20261205-005',
    'BB-DEMO-20261206-006'
);
DELETE FROM orders
WHERE order_id IN (
    'BB-DEMO-20261201-001',
    'BB-DEMO-20261202-002',
    'BB-DEMO-20261203-003',
    'BB-DEMO-20261204-004',
    'BB-DEMO-20261205-005',
    'BB-DEMO-20261206-006'
);

INSERT INTO orders (
    order_id, checkout_token, customer_name, customer_phone, delivery_address,
    subtotal, delivery_charge, total_amount, order_status, created_at
) VALUES
(
    'BB-DEMO-20261201-001',
    '1111111111111111111111111111111111111111111111111111111111111111',
    'Arjun Sharma', '+919876543210', '42 Lake Road, Bengaluru, Karnataka 560001',
    300.00, 40.00, 340.00, 'Delivered', '2026-12-01 12:30:00'
),
(
    'BB-DEMO-20261202-002',
    '2222222222222222222222222222222222222222222222222222222222222222',
    'Priya Nair', '+919812345678', '18 MG Road, Kochi, Kerala 682011',
    440.00, 40.00, 480.00, 'Out for Delivery', '2026-12-02 19:15:00'
),
(
    'BB-DEMO-20261203-003',
    '3333333333333333333333333333333333333333333333333333333333333333',
    'Rahul Verma', '+919765432109', '7 Park Street, Kolkata, West Bengal 700016',
    250.00, 40.00, 290.00, 'Preparing', '2026-12-03 13:45:00'
),
(
    'BB-DEMO-20261204-004',
    '4444444444444444444444444444444444444444444444444444444444444444',
    'Meera Iyer', '+919700112233', '103 Anna Nagar, Chennai, Tamil Nadu 600040',
    360.00, 40.00, 400.00, 'Confirmed', '2026-12-04 20:05:00'
),
(
    'BB-DEMO-20261205-005',
    '5555555555555555555555555555555555555555555555555555555555555555',
    'Vikram Singh', '+919889977665', '25 Civil Lines, Jaipur, Rajasthan 302006',
    210.00, 40.00, 250.00, 'Order Placed', '2026-12-05 11:20:00'
),
(
    'BB-DEMO-20261206-006',
    '6666666666666666666666666666666666666666666666666666666666666666',
    'Ananya Das', '+919633221100', '88 Salt Lake, Kolkata, West Bengal 700091',
    520.00, 40.00, 560.00, 'Delivered', '2026-12-06 21:10:00'
);

INSERT INTO order_items (
    order_id, food_id, food_name, quantity, unit_price, line_total
) VALUES
    ('BB-DEMO-20261201-001', 101, 'Masala Dosa', 2, 120.00, 240.00),
    ('BB-DEMO-20261201-001', 104, 'Gulab Jamun', 1, 70.00, 70.00),
    ('BB-DEMO-20261202-002', 103, 'Veg Biryani', 2, 180.00, 360.00),
    ('BB-DEMO-20261202-002', 102, 'Paneer Wrap', 1, 160.00, 160.00),
    ('BB-DEMO-20261203-003', 101, 'Masala Dosa', 1, 120.00, 120.00),
    ('BB-DEMO-20261203-003', 102, 'Paneer Wrap', 1, 160.00, 160.00),
    ('BB-DEMO-20261204-004', 103, 'Veg Biryani', 2, 180.00, 360.00),
    ('BB-DEMO-20261205-005', 104, 'Gulab Jamun', 2, 70.00, 140.00),
    ('BB-DEMO-20261205-005', 101, 'Masala Dosa', 1, 120.00, 120.00),
    ('BB-DEMO-20261206-006', 103, 'Veg Biryani', 2, 180.00, 360.00),
    ('BB-DEMO-20261206-006', 102, 'Paneer Wrap', 1, 160.00, 160.00);

INSERT INTO payments (
    order_id, payment_method, payment_status, created_at
) VALUES
    ('BB-DEMO-20261201-001', 'Cash on Delivery', 'Paid', '2026-12-01 12:30:00'),
    ('BB-DEMO-20261202-002', 'Demo UPI', 'Paid', '2026-12-02 19:15:00'),
    ('BB-DEMO-20261203-003', 'Demo Card', 'Paid', '2026-12-03 13:45:00'),
    ('BB-DEMO-20261204-004', 'Cash on Delivery', 'Pending', '2026-12-04 20:05:00'),
    ('BB-DEMO-20261205-005', 'Demo UPI', 'Paid', '2026-12-05 11:20:00'),
    ('BB-DEMO-20261206-006', 'Demo Card', 'Paid', '2026-12-06 21:10:00');
