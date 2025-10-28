<?php
$servername = "localhost";
$username = "u404291093_admin";
$password = "@Sehmal@07@";
$database = "u404291093_contactdb";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// No echo message here
?>
