<?php
require_once 'config.php';

// Check if user is admin
if (!isset($_SESSION['user']) || $_SESSION['role'] != 'admin') {
    header('Location: login.php');
    exit();
}

$error = '';
$success = '';
$order = null;

// Validate order ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: admin_orders.php');
    exit();
}

$order_id = intval($_GET['id']);

// Fetch order details
$query = "SELECT o.id, o.user_id, u.username as customer_name, o.phone_id, p.name as product_name, 
          p.price, o.quantity, o.total_price, o.status, o.order_date, o.updated_date, o.notes
          FROM orders o
          JOIN users u ON o.user_id = u.id
          JOIN phones p ON o.phone_id = p.id
          WHERE o.id = ?";

$stmt = $conn->prepare($query);
if (!$stmt) {
    $error = "Database error: " . htmlspecialchars($conn->error, ENT_QUOTES, 'UTF-8');
} else {
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 0) {
        header('Location: admin_orders.php');
        exit();
    }
    
    $order = $result->fetch_assoc();
}

// Handle status update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'update_status' && isset($_POST['status'])) {
        $new_status = $_POST['status'];
        $notes = isset($_POST['notes']) ? $_POST['notes'] : '';
        
        // Validate status
        $valid_statuses = ['Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled'];
        if (!in_array($new_status, $valid_statuses)) {
            $error = "Invalid status";
        } else {
            $update_query = "UPDATE orders SET status = ?, notes = ?, updated_date = NOW() WHERE id = ?";
            $stmt = $conn->prepare($update_query);
            
            if (!$stmt) {
                $error = "Database error: " . htmlspecialchars($conn->error, ENT_QUOTES, 'UTF-8');
            } else {
                $stmt->bind_param("ssi", $new_status, $notes, $order_id);
                
                if ($stmt->execute()) {
                    // If cancelling, restore stock
                    if ($new_status == 'Cancelled' && $order['status'] != 'Cancelled') {
                        $stock_query = "UPDATE phones SET stock = stock + ? WHERE id = ?";
                        $stock_stmt = $conn->prepare($stock_query);
                        if ($stock_stmt) {
                            $stock_stmt->bind_param("ii", $order['quantity'], $order['phone_id']);
                            $stock_stmt->execute();
                            $stock_stmt->close();
                        }
                    }
                    
                    $success = "Order updated successfully";
                    
                    // Refresh order data
                    $stmt2 = $conn->prepare($query);
                    $stmt2->bind_param("i", $order_id);
                    $stmt2->execute();
                    $result2 = $stmt2->get_result();
                    $order = $result2->fetch_assoc();
                    $stmt2->close();
                } else {
                    $error = "Error updating order: " . htmlspecialchars($stmt->error, ENT_QUOTES, 'UTF-8');
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details - Admin</title>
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
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 13px;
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
        .detail-box {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
        }
        .detail-label {
            font-weight: bold;
            color: #667eea;
            margin-bottom: 5px;
        }
        .card {
            border: none;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .card-header {
            border-radius: 8px 8px 0 0 !important;
        }
        .timeline {
            position: relative;
            padding-left: 40px;
        }
        .timeline-item {
            position: relative;
            padding: 15px 0;
            border-left: 2px solid #ddd;
            margin-left: -30px;
            padding-left: 30px;
        }
        .timeline-item::before {
            content: '';
            position: absolute;
            left: -8px;
            top: 15px;
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background-color: #667eea;
            border: 3px solid white;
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
                <div class="mb-3">
                    <a href="admin_orders.php" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Orders
                    </a>
                </div>

                <h2 class="mb-4"><i class="fas fa-receipt"></i> Order #<?php echo htmlspecialchars($order['id'], ENT_QUOTES, 'UTF-8'); ?></h2>

                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="row">
                    <!-- Order Details -->
                    <div class="col-lg-7 mb-4">
                        <div class="card">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0"><i class="fas fa-info-circle"></i> Order Information</h5>
                            </div>
                            <div class="card-body">
                                <div class="detail-box">
                                    <div class="detail-label">Customer</div>
                                    <div><?php echo htmlspecialchars($order['customer_name'], ENT_QUOTES, 'UTF-8'); ?></div>
                                </div>

                                <div class="detail-box">
                                    <div class="detail-label">Product</div>
                                    <div><?php echo htmlspecialchars($order['product_name'], ENT_QUOTES, 'UTF-8'); ?></div>
                                </div>

                                <div class="row">
                                    <div class="col-6">
                                        <div class="detail-box">
                                            <div class="detail-label">Price per Unit</div>
                                            <div>$<?php echo number_format($order['price'], 2); ?></div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="detail-box">
                                            <div class="detail-label">Quantity</div>
                                            <div><?php echo htmlspecialchars($order['quantity'], ENT_QUOTES, 'UTF-8'); ?></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="detail-box">
                                    <div class="detail-label">Total Amount</div>
                                    <div style="font-size: 24px; color: #28a745; font-weight: bold;">
                                        $<?php echo number_format($order['total_price'], 2); ?>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-6">
                                        <div class="detail-box">
                                            <div class="detail-label">Order Date</div>
                                            <div><?php echo date('M d, Y H:i', strtotime($order['order_date'])); ?></div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="detail-box">
                                            <div class="detail-label">Last Updated</div>
                                            <div><?php echo date('M d, Y H:i', strtotime($order['updated_date'])); ?></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="detail-box">
                                    <div class="detail-label">Current Status</div>
                                    <div>
                                        <span class="status-badge badge-<?php echo strtolower($order['status']); ?>">
                                            <?php echo htmlspecialchars($order['status'], ENT_QUOTES, 'UTF-8'); ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Update Form -->
                    <div class="col-lg-5">
                        <div class="card mb-4">
                            <div class="card-header bg-success text-white">
                                <h5 class="mb-0"><i class="fas fa-edit"></i> Update Order</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST" action="">
                                    <input type="hidden" name="action" value="update_status">
                                    
                                    <div class="mb-3">
                                        <label class="form-label"><i class="fas fa-tag"></i> Status</label>
                                        <select name="status" class="form-select" required>
                                            <option value="Pending" <?php echo $order['status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                            <option value="Processing" <?php echo $order['status'] == 'Processing' ? 'selected' : ''; ?>>Processing</option>
                                            <option value="Shipped" <?php echo $order['status'] == 'Shipped' ? 'selected' : ''; ?>>Shipped</option>
                                            <option value="Delivered" <?php echo $order['status'] == 'Delivered' ? 'selected' : ''; ?>>Delivered</option>
                                            <option value="Cancelled" <?php echo $order['status'] == 'Cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label"><i class="fas fa-sticky-note"></i> Notes</label>
                                        <textarea name="notes" class="form-control" rows="5" placeholder="Add order notes..."><?php echo htmlspecialchars($order['notes'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                                        <small class="text-muted">These notes are visible to the customer</small>
                                    </div>

                                    <button type="submit" class="btn btn-success w-100">
                                        <i class="fas fa-save"></i> Update Order
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header bg-info text-white">
                                <h5 class="mb-0"><i class="fas fa-history"></i> Status Timeline</h5>
                            </div>
                            <div class="card-body">
                                <div class="timeline">
                                    <div class="timeline-item">
                                        <strong>Order Placed</strong>
                                        <br><small class="text-muted"><?php echo date('M d, Y H:i', strtotime($order['order_date'])); ?></small>
                                    </div>
                                    <div class="timeline-item">
                                        <strong>Current Status</strong>
                                        <br><span class="status-badge badge-<?php echo strtolower($order['status']); ?>" style="margin-top: 5px;">
                                            <?php echo htmlspecialchars($order['status'], ENT_QUOTES, 'UTF-8'); ?>
                                        </span>
                                        <br><small class="text-muted"><?php echo date('M d, Y H:i', strtotime($order['updated_date'])); ?></small>
                                    </div>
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
