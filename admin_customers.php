<?php
include 'config.php';
if(!isset($_SESSION['user']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}

// Get all customers
$customers = $conn->query("SELECT u.id, u.username, COUNT(o.id) as order_count, SUM(o.total_price) as total_spent FROM users u LEFT JOIN orders o ON u.id = o.user_id WHERE u.role='customer' GROUP BY u.id ORDER BY u.id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Customers - Admin Dashboard</title>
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
            <a href="admin_dashboard.php">📊 Dashboard</a>
            <a href="admin.php">📱 Manage Phones</a>
            <a href="admin_orders.php">📋 Orders</a>
            <a href="admin_customers.php" class="active">👥 Customers</a>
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
                <h2 class="mb-4">Manage Customers</h2>

                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">All Customers</h5>
                    </div>
                    <div class="card-body p-0">
                        <?php if($customers->num_rows > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Username</th>
                                        <th>Total Orders</th>
                                        <th>Total Spent</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($customer = $customers->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($customer['id'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($customer['username'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td>
                                            <span class="badge bg-info">
                                                <?= htmlspecialchars($customer['order_count'] ?? 0, ENT_QUOTES, 'UTF-8') ?> Orders
                                            </span>
                                        </td>
                                        <td>$<?= htmlspecialchars(number_format($customer['total_spent'] ?? 0, 2), ENT_QUOTES, 'UTF-8') ?></td>
                                        <td>
                                            <?php if($customer['order_count'] > 0): ?>
                                                <span class="badge bg-success">Active</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">New</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php else: ?>
                        <p class="p-3 text-muted">No customers found.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="mt-3">
                    <a href="admin_dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
