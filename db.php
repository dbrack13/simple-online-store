<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);


// Database connection settings
$host = $_SERVER['HTTP_HOST'] == 'localhost' ? 'localhost' : 'sql104.infinityfree.com';
$user = $_SERVER['HTTP_HOST'] == 'localhost' ? 'root' : 'if0_36549869';
$pass = $_SERVER['HTTP_HOST'] == 'localhost' ? '1550' : '5dv06c2g';
$db_secureusers = $_SERVER['HTTP_HOST'] == 'localhost' ? 'secureusers' : 'if0_36549869_secureusers';
$db_products = $_SERVER['HTTP_HOST'] == 'localhost' ? 'product' : 'if0_36549869_products';

// Establish connections
$conn_secureusers = new mysqli($host, $user, $pass, $db_secureusers);
$conn_products = new mysqli($host, $user, $pass, $db_products);

if ($conn_secureusers->connect_error) {
    die("Connection failed: " . $conn_secureusers->connect_error);
}

if ($conn_products->connect_error) {
    die("Connection failed: " . $conn_products->connect_error);
}
?>
