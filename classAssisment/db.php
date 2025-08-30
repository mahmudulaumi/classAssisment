<?php
$host = "localhost";
$user = "root";
$pass = "";
$port = 3308; 
$db   = "LMS";

$connect = mysqli_connect($host, $user, $pass, $db, $port) or die('connection Failed'); 
?>
