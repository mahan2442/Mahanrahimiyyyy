<?php
$conn = new mysqli("localhost","root","","mahan_portfolio");
$conn->set_charset("utf8mb4");

if($conn->connect_error){
die("Database Error");
}
?>