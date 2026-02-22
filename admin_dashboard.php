<?php
include 'config.php';
if(!isset($_SESSION['user']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}

// Get statistics
$totalPhones = $conn->query("SELECT COUNT(*) as count FROM phones")->fetch_assoc()['count'];
$totalOrders = $conn->query("SELECT COUNT(*) as count FROM orders")->fetch_assoc()['count'];
$totalCustomers = $conn->query("SELECT COUNT(*) as count FROM users WHERE role='customer'")->fetch_assoc()['count'];
$totalRevenue = $conn->query("SELECT SUM(total_price) as total FROM orders")->fetch_assoc()['total'] ?? 0;

// Get recent orders
$recentOrders = $conn->query("SELECT o.id, o.quantity, o.total_price, o.order_date, p.name, u.username FROM orders o JOIN phones p ON o.phone_id = p.id JOIN users u ON o.user_id = u.id ORDER BY o.order_date DESC LIMIT 5");

// Get low stock items
$lowStock = $conn->query("SELECT id, name, stock FROM phones WHERE stock < 10 ORDER BY stock ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    .sidebar {
        background-color: #2c3e50;
        min-height: 100vh;
        padding: 20px 0;
    }
    .sidebar a {
        color: #ecf0f1;
        text-decoration: none;
        display: block;
        padding: 12px 20px;
        border-left: 3px solid transparent;
        transition: all 0.3s;
    }
    .sidebar a:hover {
        background-color: #34495e;
        border-left-color: #3498db;
        color: white;
    }
    .sidebar a.active {
        background-color: #3498db;
        border-left-color: #2980b9;
        color: white;
    }
    .stat-card {
        border-left: 4px solid #3498db;
        background: white;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .stat-card.revenue {
        border-left-color: #27ae60;
    }
    .stat-card.orders {
        border-left-color: #e74c3c;
    }
    .stat-card.customers {
        border-left-color: #f39c12;
    }
    .stat-number {
        font-size: 2rem;
        font-weight: bold;
        color: #2c3e50;
    }
    .stat-label {
        color: #7f8c8d;
        font-size: 0.95rem;
    }
    .table-hover tbody tr:hover {
        background-color: #f8f9fa;
    }
</style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2 sidebar">
            <div class="mb-4 px-3">
                <h4 class="text-white mb-3">Admin Panel</h4>
                <hr class="text-secondary">
            </div>
            <a href="admin_dashboard.php" class="active">📊 Dashboard</a>
            <a href="admin.php">📱 Manage Phones</a>
            <a href="admin_orders.php">📋 Orders</a>
            <a href="admin_customers.php">👥 Customers</a>
            <hr class="mx-3 text-secondary">
            <a href="logout.php">🚪 Logout</a>
        </div>

        <!-- Main Content -->
        <div class="col-md-10">
            <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
                <div class="container-fluid">
                    <span class="navbar-brand">Welcome, <?= htmlspecialchars($_SESSION['user'], ENT_QUOTES, 'UTF-8') ?></span>
                </div>
            </nav>

            <div class="container-fluid p-4">
                <h2 class="mb-4">Dashboard</h2>

                <!-- Statistics -->
                <div class="row mb-4">
                    <div class="col-md-3 mb-3">
                        <div class="card stat-card">
                            <div class="card-body">
                                <div class="stat-number"><?= htmlspecialchars($totalPhones, ENT_QUOTES, 'UTF-8') ?></div>
                                <div class="stat-label">Total Phones</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card stat-card orders">
                            <div class="card-body">
                                <div class="stat-number"><?= htmlspecialchars($totalOrders, ENT_QUOTES, 'UTF-8') ?></div>
                                <div class="stat-label">Total Orders</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card stat-card customers">
                            <div class="card-body">
                                <div class="stat-number"><?= htmlspecialchars($totalCustomers, ENT_QUOTES, 'UTF-8') ?></div>
                                <div class="stat-label">Total Customers</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card stat-card revenue">
                            <div class="card-body">
                                <div class="stat-number">$<?= htmlspecialchars(number_format($totalRevenue, 2), ENT_QUOTES, 'UTF-8') ?></div>
                                <div class="stat-label">Total Revenue</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Orders -->
                <div class="row mb-4">
                    <div class="col-md-7">
                        <div class="card shadow-sm">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">Recent Orders</h5>
                            </div>
                            <div class="card-body p-0">
                                <?php if($recentOrders->num_rows > 0): ?>
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Order ID</th>
                                            <th>Customer</th>
                                            <th>Phone</th>
                                            <th>Qty</th>
                                            <th>Amount</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while($order = $recentOrders->fetch_assoc()): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($order['id'], ENT_QUOTES, 'UTF-8') ?></td>
                                            <td><?= htmlspecialchars($order['username'], ENT_QUOTES, 'UTF-8') ?></td>
                                            <td><?= htmlspecialchars($order['name'], ENT_QUOTES, 'UTF-8') ?></td>
                                            <td><?= htmlspecialchars($order['quantity'], ENT_QUOTES, 'UTF-8') ?></td>
                                            <td>$<?= htmlspecialchars(number_format($order['total_price'], 2), ENT_QUOTES, 'UTF-8') ?></td>
                                            <td><?= htmlspecialchars(date('M d, Y', strtotime($order['order_date'])), ENT_QUOTES, 'UTF-8') ?></td>
                                        </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                                <?php else: ?>
                                <p class="p-3 text-muted">No orders yet.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Low Stock Alert -->
                    <div class="col-md-5">
                        <div class="card shadow-sm">
                            <div class="card-header bg-warning text-dark">
                                <h5 class="mb-0">⚠️ Low Stock Items</h5>
                            </div>
                            <div class="card-body p-0">
                                <?php if($lowStock->num_rows > 0): ?>
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Phone</th>
                                            <th>Stock</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while($item = $lowStock->fetch_assoc()): ?>
                                        <tr class="<?= $item['stock'] < 5 ? 'table-danger' : '' ?>">
                                            <td><?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?></td>
                                            <td><strong><?= htmlspecialchars($item['stock'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                                        </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                                <?php else: ?>
                                <p class="p-3 text-muted">All items well stocked.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="row">
                    <div class="col-12">
                        <div class="card shadow-sm">
                            <div class="card-header bg-secondary text-white">
                                <h5 class="mb-0">Quick Actions</h5>
                            </div>
                            <div class="card-body">
                                <a href="admin.php" class="btn btn-primary me-2">Manage Phones</a>
                                <a href="admin_orders.php" class="btn btn-info me-2">View Orders</a>
                                <a href="admin_customers.php" class="btn btn-success">View Customers</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
