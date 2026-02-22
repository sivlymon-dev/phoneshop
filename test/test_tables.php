<?php
$c = new mysqli("localhost","root","","phoneshop");
if($c->connect_error) { echo "ERR:".$c->connect_error; exit; }
$res = $c->query("SHOW TABLES LIKE 'orders'");
if($res && $res->num_rows > 0) {
    echo "orders table exists\n";
} else {
    echo "orders table NOT found\n";
}
$res2 = $c->query("SHOW TABLES LIKE 'users'");
if($res2 && $res2->num_rows > 0) echo "users table exists\n"; else echo "users table NOT found\n";
?>