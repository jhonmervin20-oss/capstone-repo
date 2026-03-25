<?php
$host = 'localhost';
$dbname = 'restaurant_management_db';
$username = 'root';
$password = ''; 


$conn = mysqli_connect($host, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>