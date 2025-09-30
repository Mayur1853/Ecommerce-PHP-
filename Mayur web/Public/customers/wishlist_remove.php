<?php

include('../confingfiles/connection.php');

if (isset($_GET['wishlist_id'])) {

    $wishlist_id = $_GET['wishlist_id'];

    $sql = "DELETE FROM wishlist WHERE wishlist_id='$wishlist_id' ";
    $stmt = $conn->prepare($sql);

    if ($stmt->execute()) {
        echo "Product Deleted successfully!";
        header('Location: ' . base_url('../customers/display.php'));
    } else {
        echo "Error: " . $stmt->error;
    }
}



$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM wishlist WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: wishlist.php");
