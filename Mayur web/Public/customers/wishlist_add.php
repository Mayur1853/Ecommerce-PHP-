<?php
session_start();
include('../confingfiles/connection.php');

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'Customer') {
    die("Access denied.");
}

$person_id = $_SESSION['person_id'];

if (!isset($_POST['product_id'])) {
    die("Product ID missing.");
}

$product_id = $_POST['product_id'];

// Check duplicate
$check = $conn->prepare("SELECT * FROM wishlist WHERE person_id = ? AND product_id = ?");
$check->bind_param("ii", $person_id, $product_id);
$check->execute();
$res = $check->get_result();

if ($res->num_rows === 0) {
    $stmt = $conn->prepare("INSERT INTO wishlist (person_id, product_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $person_id, $product_id);
    $stmt->execute();
}

header("Location:".base_url('/customers/wishlist_display.php'));
exit();
