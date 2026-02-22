<?php
include 'config.php';
if(!isset($_SESSION['user']) || $_SESSION['role'] != 'customer'){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Orders</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {
        background-color: #f8f9fa;
    }
    .navbar-brand {
        font-weight: bold;
        font-size: 1.5rem;
    }
    .section-title {
        margin-bottom: 30px;
        font-weight: bold;
        color: #333;
    }
    .card {
        border: none;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .table-hover tbody tr:hover {
        background-color: #f8f9fa;
    }
    .order-id {
        font-weight: bold;
        color: #667eea;
    }
    .price {
        color: #28a745;
        font-weight: bold;
    }
    .status-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
    }
    .status-pending { background: #fff3cd; color: #856404; }
    .status-processing { background: #cfe2ff; color: #084298; }
    .status-shipped { background: #e7d4f5; color: #6f42c1; }
    .status-delivered { background: #d1e7dd; color: #0f5132; }
    .status-cancelled { background: #f8d7da; color: #842029; }
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="index.php">📱 Phone Shop</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <span class="nav-link text-white">👋 Hello, <?= htmlspecialchars($_SESSION['user'], ENT_QUOTES, 'UTF-8') ?></span>
        </li>
        <li class="nav-item">
          <a href="customer_orders.php" class="nav-link text-white-50 text-decoration-none">
            📦 My Orders
          </a>
        </li>
        <li class="nav-item">
          <a href="logout.php" class="nav-link text-white-50 text-decoration-none">🚪 Logout</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-4 mb-5">
    <h2 class="section-title">📋 My Order History</h2>
    
    <?php
    $stmt = $conn->prepare("SELECT o.id, o.phone_id, o.quantity, o.total_price, o.status, o.order_date, o.notes, p.name FROM orders o JOIN phones p ON o.phone_id = p.id WHERE o.user_id = ? ORDER BY o.order_date DESC");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if($result->num_rows > 0):
    ?>
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">All Orders</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Order ID</th>
                            <th>Phone</th>
                            <th>Quantity</th>
                            <th>Total Price</th>
                            <th>Status</th>
                            <th>Order Date</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php while($order = $result->fetch_assoc()): ?>
                        <tr>
                            <td><span class="order-id">#<?= htmlspecialchars($order['id'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td><?= htmlspecialchars($order['name'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><span class="badge bg-info"><?= htmlspecialchars($order['quantity'], ENT_QUOTES, 'UTF-8') ?> units</span></td>
                            <td><span class="price">$<?= htmlspecialchars(number_format($order['total_price'], 2), ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td>
                                <span class="status-badge status-<?= strtolower(str_replace(' ', '_', $order['status'])) ?>">
                                    <?= htmlspecialchars($order['status'], ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars(date('M d, Y H:i', strtotime($order['order_date'])), ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <?php if($order['notes']): ?>
                                    <small class="text-muted"><?= htmlspecialchars(substr($order['notes'], 0, 30), ENT_QUOTES, 'UTF-8') ?>...</small>
                                <?php else: ?>
                                    <small class="text-muted">-</small>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php else: ?>
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <h5 class="alert-heading">📭 No Orders Yet</h5>
            <p>You haven't placed any orders yet. Start shopping to see your orders here!</p>
            <a href="index.php" class="btn btn-primary btn-sm">Continue Shopping</a>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <div class="mt-4">
        <a href="index.php" class="btn btn-secondary">← Back to Shop</a>
    </div>
</div>

<footer class="bg-light mt-5 py-4 border-top">
    <div class="container text-center text-muted">
        <p>&copy; 2026 Phone Shop. All rights reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
