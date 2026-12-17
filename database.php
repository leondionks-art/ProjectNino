<?php

// 1. DATABASE CONNECTION
$host = "db";
$username = "root";
$password = "rootpassword";
$dbname = "employee_db";

$conn = mysqli_connect($host, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
