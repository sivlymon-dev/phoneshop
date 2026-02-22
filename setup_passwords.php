<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "phoneshop");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Update admin user with bcrypt hash of password '123'
$admin_hash = '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcg7b3XeKeUxWdeS86E36CHqV36';
$stmt = $conn->prepare("UPDATE users SET password = ? WHERE username = 'admin'");
$stmt->bind_param("s", $admin_hash);
$stmt->execute();
echo "✓ Admin password updated<br>";

// Update or create demo customer
$customer_hash = '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcg7b3XeKeUxWdeS86E36CHqV36';
$stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES ('customer', ?, 'customer') ON DUPLICATE KEY UPDATE password = ?");
$stmt->bind_param("ss", $customer_hash, $customer_hash);
$stmt->execute();
echo "✓ Customer password updated<br>";

$conn->close();
echo "<br><strong>Login Credentials Fixed!</strong><br>";
echo "Admin: admin / 123<br>";
echo "Customer: customer / 123<br>";
?>
