<?php
include 'config.php';
if(!isset($_SESSION['user']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}

// Add Phone
if(isset($_POST['add'])){
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $brand = isset($_POST['brand']) ? trim($_POST['brand']) : '';
    $price = isset($_POST['price']) ? floatval($_POST['price']) : 0;
    $stock = isset($_POST['stock']) ? intval($_POST['stock']) : 0;

    if(empty($name) || empty($brand) || $price <= 0 || $stock <= 0){
        $error = "Please fill all fields with valid values!";
    } else {
        $image = 'default.png';
        if(isset($_FILES['image']) && $_FILES['image']['name'] != '' && $_FILES['image']['error'] == 0){
            $allowed = array('jpg', 'jpeg', 'png', 'gif');
            $filename = strtolower(basename($_FILES['image']['name']));
            $ext = pathinfo($filename, PATHINFO_EXTENSION);
            
            if(in_array($ext, $allowed) && $_FILES['image']['size'] <= 5000000){
                $image = time().'_'.$filename;
                if(!is_dir('images')) mkdir('images', 0755, true);
                move_uploaded_file($_FILES['image']['tmp_name'], 'images/'.$image);
            }
        }

        $stmt = $conn->prepare("INSERT INTO phones (name,brand,price,stock,image) VALUES (?,?,?,?,?)");
        $stmt->bind_param("ssdis",$name,$brand,$price,$stock,$image);
        if($stmt->execute()){
            $success = "Phone added successfully!";
        } else {
            $error = "Error adding phone!";
        }
    }
}

// Delete Phone
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM phones WHERE id=?");
    $stmt->bind_param("i", $id);
    if($stmt->execute()){
        $success = "Phone deleted successfully!";
    }
    header("Location: admin.php");
    exit();
}

// Fetch Phones
$phones = $conn->query("SELECT * FROM phones");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Phones - Admin Dashboard</title>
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
    .phone-image {
        max-width: 60px;
        max-height: 60px;
        object-fit: cover;
        border-radius: 4px;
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
            <a href="admin_dashboard.php">📊 Dashboard</a>
            <a href="admin.php" class="active">📱 Manage Phones</a>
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
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>Manage Phones</h2>
                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addModal">
                        ➕ Add New Phone
                    </button>
                </div>

                <?php if(isset($success)) echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>".htmlspecialchars($success, ENT_QUOTES, 'UTF-8')."<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>"; ?>
                <?php if(isset($error)) echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>".htmlspecialchars($error, ENT_QUOTES, 'UTF-8')."<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>"; ?>

                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">All Phones</h5>
                    </div>
                    <div class="card-body p-0">
                        <?php if($phones->num_rows > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Image</th>
                                        <th>Name</th>
                                        <th>Brand</th>
                                        <th>Price</th>
                                        <th>Stock</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($phone=$phones->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($phone['id'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td>
                                            <?php if(file_exists('images/'.$phone['image'])): ?>
                                                <img src="images/<?= htmlspecialchars($phone['image'], ENT_QUOTES, 'UTF-8') ?>" class="phone-image" alt="<?= htmlspecialchars($phone['name'], ENT_QUOTES, 'UTF-8') ?>">
                                            <?php else: ?>
                                                <div class="bg-secondary text-white p-2" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                                                    <small>No Img</small>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= htmlspecialchars($phone['name'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($phone['brand'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><strong>$<?= htmlspecialchars($phone['price'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                                        <td>
                                            <span class="badge <?= $phone['stock'] > 10 ? 'bg-success' : 'bg-warning' ?>">
                                                Stock: <?= htmlspecialchars($phone['stock'], ENT_QUOTES, 'UTF-8') ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="admin_edit.php?id=<?= htmlspecialchars($phone['id'], ENT_QUOTES, 'UTF-8') ?>" class="btn btn-primary btn-sm">✏️ Edit</a>
                                            <a href="admin.php?delete=<?= htmlspecialchars($phone['id'], ENT_QUOTES, 'UTF-8') ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this phone?')">🗑️ Delete</a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php else: ?>
                        <p class="p-3 text-muted">No phones found. <a href="#" data-bs-toggle="modal" data-bs-target="#addModal">Add one now</a></p>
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

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" enctype="multipart/form-data">
      <div class="modal-content">
        <div class="modal-header bg-success text-white">
          <h5 class="modal-title">Add New Phone</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
            <div class="mb-3">
                <label class="form-label">Phone Name *</label>
                <input type="text" name="name" class="form-control" placeholder="e.g., iPhone 15 Pro" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Brand *</label>
                <input type="text" name="brand" class="form-control" placeholder="e.g., Apple" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Price ($) *</label>
                <input type="number" step="0.01" name="price" class="form-control" placeholder="0.00" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Stock Quantity *</label>
                <input type="number" name="stock" class="form-control" placeholder="0" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Product Image</label>
                <input type="file" name="image" class="form-control" accept="image/*">
                <small class="text-muted">Accepted formats: JPG, PNG, GIF (Max 5MB)</small>
            </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" name="add" class="btn btn-success">Add Phone</button>
        </div>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
