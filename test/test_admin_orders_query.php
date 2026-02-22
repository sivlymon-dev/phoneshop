<?php
require 'config.php';
$query = "SELECT o.id, o.user_id, u.username as customer_name, o.phone_id, p.name as product_name, 
          o.quantity, o.total_price, o.status, o.order_date, o.updated_date
          FROM orders o
          JOIN users u ON o.user_id = u.id
          JOIN phones p ON o.phone_id = p.id
          ORDER BY o.order_date DESC";
$res = $conn->query($query);
if(!$res) {
    echo "ERROR: ".$conn->error."\n";
} else {
    echo "OK rows: ".$res->num_rows."\n";
}
?>