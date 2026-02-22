<?php
include 'config.php';
if(!isset($_SESSION['user']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$stmt = $conn->prepare("SELECT * FROM phones WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$phone = $stmt->get_result()->fetch_assoc();

if(!$phone){
    header("Location: admin.php");
    exit();
}

if(isset($_POST['update'])){
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $brand = isset($_POST['brand']) ? trim($_POST['brand']) : '';
    $price = isset($_POST['price']) ? floatval($_POST['price']) : 0;
    $stock = isset($_POST['stock']) ? intval($_POST['stock']) : 0;

    if(empty($name) || empty($brand) || $price <= 0 || $stock < 0){
        $error = "Please fill all fields with valid values!";
    } else {
        $image = $phone['image'];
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

        $stmt = $conn->prepare("UPDATE phones SET name=?,brand=?,price=?,stock=?,image=? WHERE id=?");
        $stmt->bind_param("ssdisi",$name,$brand,$price,$stock,$image,$id);
        if($stmt->execute()){
            $success = "Phone updated successfully!";
            // Refresh phone data
            $stmt = $conn->prepare("SELECT * FROM phones WHERE id=?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $phone = $stmt->get_result()->fetch_assoc();
        } else {
            $error = "Error updating phone!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Phone - Admin Dashboard</title>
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
    .form-control {
        border: 2px solid #e0e0e0;
        border-radius: 8px;
    }
    .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }
    .phone-image-preview {
        max-width: 150px;
        max-height: 150px;
        object-fit: cover;
        border-radius: 8px;
        margin-bottom: 15px;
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
                <h2 class="mb-4">Edit Phone</h2>

                <?php if(isset($success)) echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>".htmlspecialchars($success, ENT_QUOTES, 'UTF-8')."<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>"; ?>
                <?php if(isset($error)) echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>".htmlspecialchars($error, ENT_QUOTES, 'UTF-8')."<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>"; ?>

                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Update Phone Details</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Phone Name *</label>
                                        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($phone['name'], ENT_QUOTES, 'UTF-8') ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Brand *</label>
                                        <input type="text" name="brand" class="form-control" value="<?= htmlspecialchars($phone['brand'], ENT_QUOTES, 'UTF-8') ?>" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Price ($) *</label>
                                        <input type="number" step="0.01" name="price" class="form-control" value="<?= htmlspecialchars($phone['price'], ENT_QUOTES, 'UTF-8') ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Stock Quantity *</label>
                                        <input type="number" name="stock" class="form-control" value="<?= htmlspecialchars($phone['stock'], ENT_QUOTES, 'UTF-8') ?>" required>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Product Image</label>
                                <div class="mb-2">
                                    <?php if(file_exists('images/'.$phone['image'])): ?>
                                        <img src="images/<?= htmlspecialchars($phone['image'], ENT_QUOTES, 'UTF-8') ?>" class="phone-image-preview" alt="<?= htmlspecialchars($phone['name'], ENT_QUOTES, 'UTF-8') ?>">
                                    <?php else: ?>
                                        <div class="bg-secondary text-white p-3 text-center" style="width: 150px; height: 150px; display: flex; align-items: center; justify-content: center; border-radius: 8px;">
                                            No Image
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <input type="file" name="image" class="form-control" accept="image/*">
                                <small class="text-muted">Leave blank to keep current image. Accepted: JPG, PNG, GIF (Max 5MB)</small>
                            </div>

                            <div class="d-flex gap-2 mt-4">
                                <button type="submit" name="update" class="btn btn-success btn-lg">
                                    ✓ Update Phone
                                </button>
                                <a href="admin.php" class="btn btn-secondary btn-lg">
                                    ← Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
