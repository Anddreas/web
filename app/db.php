<?php
// db.php

$servername = "mysql-db";   // <- this is the container name on the same network
$username   = "root";
$password   = "root123";    // whatever you set when starting the MySQL container
$database   = "myapp";      // your actual database

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Ошибка подключения: " . mysqli_connect_error());
}
?>