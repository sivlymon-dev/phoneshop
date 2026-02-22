<?php
require 'config.php';
$query = "SELECT o.id FROM orders o JOIN users u ON o.user_id = u.id JOIN phones p ON o.phone_id = p.id LIMIT 1";
$res = $conn->query($query);
if(!$res){
    echo "ERROR: ".$conn->error."\n";
} else {
    echo "OK, rows: ".$res->num_rows."\n";
}
?>