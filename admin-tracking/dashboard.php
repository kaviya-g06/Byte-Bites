
<?php
require_once __DIR__ . '/../orders/config/order_helpers.php';

// Admin authentication check
if (empty($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

// Database connection
$pdo = order_database();

// Search input
$search = trim($_GET['search'] ?? '');

// Available order statuses
$statuses = ORDER_STATUS_VALUES;

// Dashboard statistics
$stats = [];

try {
    $totalOrders = (int) $pdo->query(
        "SELECT COUNT(*) FROM orders"
    )->fetchColumn();

    foreach ($statuses as $status) {
        $stmt = $pdo->prepare(
            "SELECT COUNT(*) FROM orders WHERE order_status = ?"
        );

        $stmt->execute([$status]);
        $stats[$status] = (int) $stmt->fetchColumn();
    }

    // Fetch recent orders
    $sql = "SELECT
                order_id,
                customer_name,
                customer_phone,
                total_amount,
                order_status,
                created_at
            FROM orders";

    $params = [];

    if ($search !== '') {
        $sql .= " WHERE order_id LIKE ?";
        $params[] = '%' . $search . '%';
    }

    $sql .= " ORDER BY created_at DESC LIMIT 50";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $exception) {
    error_log('Admin dashboard error: ' . $exception->getMessage());

    $totalOrders = 0;
    $orders = [];
    $stats = array_fill_keys($statuses, 0);

    $databaseError = true;
}

// Safe HTML output
function admin_escape($value): string
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Byte-Bites | Admin Dashboard</title>

    <link rel="stylesheet" href="assets/css/admin.css">
</head>

<body>

<div class="dashboard">

    <!-- Header -->
    <header class="topbar">

        <div>
            <h1>Byte-Bites</h1>
            <p>Order Tracking Admin Panel</p>
        </div>

        <a href="logout.php" class="logout-btn">
            Logout
        </a>

    </header>

    <!-- Main Content -->
    <main class="content">

        <h2>Dashboard Overview</h2>

        <p class="dashboard-description">
            Monitor and manage customer orders.
        </p>

        <?php if (!empty($databaseError)): ?>

            <div class="error-message">
                Unable to load order information.
                Please check the database connection.
            </div>

        <?php else: ?>

            <!-- Statistics -->
            <section class="stats-grid">

                <div class="stat-card">
                    <h3>Total Orders</h3>
                    <p><?= $totalOrders ?></p>
                </div>

                <?php foreach ($statuses as $status): ?>

                    <div class="stat-card">
                        <h3>
                            <?= admin_escape($status) ?>
                        </h3>

                        <p>
                            <?= $stats[$status] ?>
                        </p>
                    </div>

                <?php endforeach; ?>

            </section>

            <!-- Orders Section -->
            <section class="orders-section">

                <div class="section-heading">
                    <h2>Recent Orders</h2>
                    <p>Latest customer orders</p>
                </div>

                <!-- Search -->
                <form method="GET" class="search-form">

                    <input
                        type="text"
                        name="search"
                        placeholder="Search by Order ID..."
                        value="<?= admin_escape($search) ?>"
                    >

                    <button type="submit">
                        Search
                    </button>

                    <a href="dashboard.php">
                        Clear
                    </a>

                </form>

                <!-- Orders Table -->
                <div class="table-wrapper">

                    <table>

                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Phone</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Order Date</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php if (!empty($orders)): ?>

                            <?php foreach ($orders as $order): ?>

                                <tr>

                                    <td>
                                        <strong>
                                            #<?= admin_escape(
                                                $order['order_id']
                                            ) ?>
                                        </strong>
                                    </td>

                                    <td>
                                        <?= admin_escape(
                                            $order['customer_name']
                                        ) ?>
                                    </td>

                                    <td>
                                        <?= admin_escape(
                                            $order['customer_phone']
                                        ) ?>
                                    </td>

                                    <td>
                                        ₹<?= number_format(
                                            (float) $order['total_amount'],
                                            2
                                        ) ?>
                                    </td>

                                    <td>
                                        <span class="status">
                                            <?= admin_escape(
                                                $order['order_status']
                                            ) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?= admin_escape(
                                            $order['created_at']
                                        ) ?>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="6" class="empty-message">
                                    No orders found.
                                </td>
                            </tr>

                        <?php endif; ?>

                        </tbody>

                    </table>

                </div>

                <p class="results-count">
                    Showing <?= count($orders) ?> order(s)
                </p>

            </section>

        <?php endif; ?>

    </main>

    <!-- Footer -->
    <footer class="footer">
        <p>Byte-Bites Order Management System</p>
    </footer>

</div>

</body>
</html>
