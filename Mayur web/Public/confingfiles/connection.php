<?php
include __DIR__ . '/../config.php';

$servername = "localhost";
$username = "root";
$password = "";
$db = "users";

// Creating a connection
$conn = new mysqli($servername, $username, $password, $db);

// Checking the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    // echo "Connection established...";
}
?>
