<?php
include_once 'config.php';
function connectDB($database){
    $host = 'localhost';
    $username = 'root';
    $password = '';
    $conn = mysqli_connect($host, $username, $password, $database);
    return $conn;
}

$db = 'tiffinsbynaari'; 
$conn = connectDB($db);

if (!$conn) {
    die("Couldn't connect to database: " . mysqli_connect_error());
}
?>
