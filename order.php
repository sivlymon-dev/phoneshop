<?php
include 'config.php';
if(!isset($_SESSION['user']) || $_SESSION['role'] != 'customer'){
    header("Location: login.php");
    exit();
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$stmt = $conn->prepare("SELECT * FROM phones WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$phone = $stmt->get_result()->fetch_assoc();

if(!$phone){
    header("Location: index.php");
    exit();
}

if(isset($_POST['order'])){
    if(!isset($_POST['quantity']) || $_POST['quantity'] === ''){
        $error = "Please enter a quantity!";
    } else {
        $quantity = intval($_POST['quantity']);
        
        if($quantity < 1 || $quantity > $phone['stock']){
            $error = "Invalid quantity!";
        } else {
            $total = $phone['price'] * $quantity;

            $stmt = $conn->prepare("INSERT INTO orders (user_id,phone_id,quantity,total_price) VALUES (?,?,?,?)");
            $stmt->bind_param("iiid", $_SESSION['user_id'], $id, $quantity, $total);
            $stmt->execute();

            // Reduce stock
            $stmt = $conn->prepare("UPDATE phones SET stock = stock - ? WHERE id=?");
            $stmt->bind_param("ii", $quantity, $id);
            $stmt->execute();

            header("Location: index.php?order=success");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Order Phone</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h3>Order <?= htmlspecialchars($phone['name'], ENT_QUOTES, 'UTF-8') ?></h3>
    <?php if(isset($error)) echo "<div class='alert alert-danger'>".htmlspecialchars($error, ENT_QUOTES, 'UTF-8')."</div>"; ?>
    <form method="POST">
        <p>Price: $<?= htmlspecialchars($phone['price'], ENT_QUOTES, 'UTF-8') ?> | Stock: <?= htmlspecialchars($phone['stock'], ENT_QUOTES, 'UTF-8') ?></p>
        <div class="mb-3">
            <label>Quantity</label>
            <input type="number" name="quantity" min="1" max="<?= $phone['stock'] ?>" class="form-control" required>
        </div>
        <button type="submit" name="order" class="btn btn-success">Place Order</button>
        <a href="index.php" class="btn btn-secondary">Back</a>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
