<?php
include 'config.php';

if(!isset($_POST['order_id'])){
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit();
}

$order_id = intval($_POST['order_id']);
$user_id = $_SESSION['user_id'] ?? null;
$is_admin = $_SESSION['role'] === 'admin';

// Get order details
$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if(!$order){
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Order not found']);
    exit();
}

// Check permission
if(!$is_admin && $order['user_id'] != $user_id){
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Permission denied']);
    exit();
}

// Only allow cancellation of pending orders
if($order['status'] !== 'Pending'){
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Only pending orders can be cancelled']);
    exit();
}

// Restore stock
$stmt = $conn->prepare("UPDATE phones SET stock = stock + ? WHERE id = ?");
$stmt->bind_param("ii", $order['quantity'], $order['phone_id']);
$stmt->execute();

// Cancel order
$status = 'Cancelled';
$stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
$stmt->bind_param("si", $status, $order_id);

if($stmt->execute()){
    echo json_encode(['success' => true, 'message' => 'Order cancelled successfully']);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error cancelling order']);
}
?>
