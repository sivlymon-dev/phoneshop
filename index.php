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
<title>Shop - Phone Store</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {
        background-color: #f8f9fa;
    }
    .navbar-brand {
        font-weight: bold;
        font-size: 1.5rem;
    }
    .card {
        transition: transform 0.3s, box-shadow 0.3s;
        border: none;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 16px rgba(0,0,0,0.15);
    }
    .card-img-top {
        object-fit: cover;
        height: 200px;
        background-color: #e9ecef;
    }
    .price-tag {
        font-size: 1.5rem;
        color: #28a745;
        font-weight: bold;
    }
    .stock-status {
        font-size: 0.9rem;
        padding: 4px 8px;
        border-radius: 4px;
    }
    .stock-good {
        background-color: #d4edda;
        color: #155724;
    }
    .stock-low {
        background-color: #fff3cd;
        color: #856404;
    }
    .container mt-4 {
        padding-top: 30px;
    }
    .section-title {
        margin-bottom: 30px;
        font-weight: bold;
        color: #333;
    }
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

<div class="container mt-4">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="section-title">Available Phones</h2>
        </div>
    </div>
    
    <div class="row">
    <?php
    $result = $conn->query("SELECT * FROM phones");
    if($result && $result->num_rows > 0):
        while($phone = $result->fetch_assoc()):
    ?>
        <div class="col-md-4 col-lg-3 mb-4">
            <div class="card h-100">
                <?php if(file_exists('images/'.$phone['image'])): ?>
                    <img src="images/<?= htmlspecialchars($phone['image'], ENT_QUOTES, 'UTF-8') ?>" class="card-img-top" alt="<?= htmlspecialchars($phone['name'], ENT_QUOTES, 'UTF-8') ?>">
                <?php else: ?>
                    <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center">
                        <span class="text-white">No Image</span>
                    </div>
                <?php endif; ?>
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title"><?= htmlspecialchars($phone['name'], ENT_QUOTES, 'UTF-8') ?></h5>
                    <p class="card-text text-muted"><?= htmlspecialchars($phone['brand'], ENT_QUOTES, 'UTF-8') ?></p>
                    <p class="price-tag mb-2">$<?= htmlspecialchars($phone['price'], ENT_QUOTES, 'UTF-8') ?></p>
                    <p class="mb-3">
                        <span class="stock-status <?= $phone['stock'] > 10 ? 'stock-good' : 'stock-low' ?>">
                            Stock: <?= htmlspecialchars($phone['stock'], ENT_QUOTES, 'UTF-8') ?>
                        </span>
                    </p>
                    <a href="order.php?id=<?= htmlspecialchars($phone['id'], ENT_QUOTES, 'UTF-8') ?>" class="btn btn-primary mt-auto">
                        🛒 Order Now
                    </a>
                </div>
            </div>
        </div>
    <?php endwhile;
    else: ?>
        <div class="col-12">
            <div class="alert alert-info">
                <h5>No phones available yet</h5>
                <p>Come back soon for new products!</p>
            </div>
        </div>
    <?php endif; ?>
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
