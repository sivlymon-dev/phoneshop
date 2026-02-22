<?php
require_once 'config.php';

// Check if user is admin
if (!isset($_SESSION['user']) || $_SESSION['role'] != 'admin') {
    header('Location: login.php');
    exit();
}

$error = '';
$orders = null;

// Fetch all orders with customer and product information
$query = "SELECT o.id, o.user_id, u.username as customer_name, o.phone_id, p.name as product_name, 
          o.quantity, o.total_price, o.status, o.order_date, o.updated_date
          FROM orders o
          JOIN users u ON o.user_id = u.id
          JOIN phones p ON o.phone_id = p.id
          ORDER BY o.order_date DESC";

$orders = $conn->query($query);

if (!$orders) {
    $error = "Error loading orders: " . htmlspecialchars($conn->error, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Management - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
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
        .sidebar .brand {
            color: #ecf0f1;
            font-weight: bold;
            font-size: 18px;
            padding: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            margin-bottom: 20px;
        }
        .content {
            padding: 30px;
        }
        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            display: inline-block;
        }
        .badge-pending {
            background-color: #ffc107;
            color: #000;
        }
        .badge-processing {
            background-color: #0dcaf0;
            color: #000;
        }
        .badge-shipped {
            background-color: #6f42c1;
            color: white;
        }
        .badge-delivered {
            background-color: #198754;
            color: white;
        }
        .badge-cancelled {
            background-color: #dc3545;
            color: white;
        }
        .table-responsive {
            border-radius: 8px;
            overflow: hidden;
        }
        .card {
            border: none;
            border-radius: 8px;
        }
        .card-header {
            border-radius: 8px 8px 0 0 !important;
        }
        .btn-action {
            padding: 6px 12px;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar">
                <div class="brand">
                    <i class="fas fa-cog"></i> Admin Panel
                </div>
                <a href="admin_dashboard.php"><i class="fas fa-chart-line"></i> Dashboard</a>
                <a href="admin.php"><i class="fas fa-mobile-alt"></i> Manage Phones</a>
                <a href="admin_orders.php" class="active"><i class="fas fa-shopping-cart"></i> Orders</a>
                <a href="admin_customers.php"><i class="fas fa-users"></i> Customers</a>
                <hr style="border-color: rgba(255, 255, 255, 0.2); margin: 20px 0;">
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 content">
                <h2 class="mb-4"><i class="fas fa-shopping-cart"></i> Order Management</h2>

                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-list"></i> All Orders</h5>
                    </div>
                    <div class="card-body p-0">
                        <?php if ($orders && $orders->num_rows > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Order ID</th>
                                            <th>Customer</th>
                                            <th>Product</th>
                                            <th>Quantity</th>
                                            <th>Total</th>
                                            <th>Status</th>
                                            <th>Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($order = $orders->fetch_assoc()): ?>
                                            <tr>
                                                <td><strong>#<?php echo htmlspecialchars($order['id'], ENT_QUOTES, 'UTF-8'); ?></strong></td>
                                                <td><?php echo htmlspecialchars($order['customer_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                                                <td><?php echo htmlspecialchars($order['product_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                                                <td><?php echo htmlspecialchars($order['quantity'], ENT_QUOTES, 'UTF-8'); ?></td>
                                                <td>$<?php echo number_format($order['total_price'], 2); ?></td>
                                                <td>
                                                    <span class="status-badge badge-<?php echo strtolower($order['status']); ?>">
                                                        <?php echo htmlspecialchars($order['status'], ENT_QUOTES, 'UTF-8'); ?>
                                                    </span>
                                                </td>
                                                <td><?php echo date('M d, Y', strtotime($order['order_date'])); ?></td>
                                                <td>
                                                    <a href="admin_order_details.php?id=<?php echo htmlspecialchars($order['id'], ENT_QUOTES, 'UTF-8'); ?>" 
                                                       class="btn btn-sm btn-primary btn-action">
                                                        <i class="fas fa-eye"></i> Details
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="p-4 text-center text-muted">
                                <i class="fas fa-inbox" style="font-size: 3rem; opacity: 0.3;"></i>
                                <p class="mt-3">No orders found</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
