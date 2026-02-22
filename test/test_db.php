<?php
$c = new mysqli("localhost","root","","phoneshop");
if($c->connect_error) {
    echo "ERR:".$c->connect_error;
} else {
    echo "OK";
}
?>