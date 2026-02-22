<?php
include 'config.php';

// If user is logged in, redirect to appropriate page
if(isset($_SESSION['user'])){
    if($_SESSION['role'] == 'admin'){
        header("Location: admin.php");
    } else {
        header("Location: index.php");
    }
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Phone Shop - Home</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    .hero-section {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 80px 0;
        text-align: center;
    }
    .hero-section h1 {
        font-size: 3.5rem;
        font-weight: bold;
        margin-bottom: 20px;
    }
    .hero-section p {
        font-size: 1.2rem;
        margin-bottom: 30px;
    }
    .card {
        transition: transform 0.3s, box-shadow 0.3s;
    }
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.2);
    }
    .feature-icon {
        font-size: 3rem;
        margin-bottom: 15px;
    }
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="home.php">📱 Phone Shop</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
        <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
        <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <h1>Welcome to Phone Shop</h1>
        <p>Discover the latest and greatest phones at unbeatable prices</p>
        <a href="register.php" class="btn btn-light btn-lg me-3">Start Shopping</a>
        <a href="login.php" class="btn btn-outline-light btn-lg">Sign In</a>
    </div>
</section>

<!-- Features Section -->
<section id="features" class="py-5">
    <div class="container">
        <h2 class="text-center mb-5">Why Choose Us?</h2>
        <div class="row">
            <div class="col-md-4 text-center mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="feature-icon">💰</div>
                        <h5 class="card-title">Best Prices</h5>
                        <p class="card-text">Get the best deals on latest phones with competitive pricing</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 text-center mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="feature-icon">🚚</div>
                        <h5 class="card-title">Fast Delivery</h5>
                        <p class="card-text">Quick and reliable shipping to your doorstep</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 text-center mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="feature-icon">🔒</div>
                        <h5 class="card-title">Secure Shopping</h5>
                        <p class="card-text">Safe and secure transactions with data protection</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Products Preview -->
<section class="bg-light py-5">
    <div class="container">
        <h2 class="text-center mb-5">Featured Phones</h2>
        <div class="row">
        <?php
        $result = $conn->query("SELECT * FROM phones LIMIT 3");
        if($result && $result->num_rows > 0){
            while($phone = $result->fetch_assoc()):
        ?>
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100">
                    <?php if(file_exists('images/'.$phone['image'])): ?>
                        <img src="images/<?= htmlspecialchars($phone['image'], ENT_QUOTES, 'UTF-8') ?>" class="card-img-top" alt="<?= htmlspecialchars($phone['name'], ENT_QUOTES, 'UTF-8') ?>">
                    <?php else: ?>
                        <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center" style="height: 200px;">
                            <span class="text-white">No Image</span>
                        </div>
                    <?php endif; ?>
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($phone['name'], ENT_QUOTES, 'UTF-8') ?></h5>
                        <p class="card-text text-muted"><?= htmlspecialchars($phone['brand'], ENT_QUOTES, 'UTF-8') ?></p>
                        <h4 class="text-primary">$<?= htmlspecialchars($phone['price'], ENT_QUOTES, 'UTF-8') ?></h4>
                        <p class="text-sm text-success">Stock: <?= htmlspecialchars($phone['stock'], ENT_QUOTES, 'UTF-8') ?></p>
                    </div>
                </div>
            </div>
        <?php endwhile;
        } else {
            echo '<div class="col-12"><p class="text-center">No phones available yet.</p></div>';
        }
        ?>
        </div>
        <div class="text-center mt-4">
            <a href="login.php" class="btn btn-primary btn-lg">View All Products</a>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="bg-dark text-white py-4 mt-5">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-3">
                <h5>About Us</h5>
                <p>We provide the best phones at competitive prices.</p>
            </div>
            <div class="col-md-4 mb-3">
                <h5>Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="login.php" class="text-white-50 text-decoration-none">Login</a></li>
                    <li><a href="register.php" class="text-white-50 text-decoration-none">Register</a></li>
                </ul>
            </div>
            <div class="col-md-4 mb-3">
                <h5>Contact</h5>
                <p>Email: info@phoneshop.com</p>
            </div>
        </div>
        <hr>
        <p class="text-center text-white-50">&copy; 2026 Phone Shop. All rights reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
