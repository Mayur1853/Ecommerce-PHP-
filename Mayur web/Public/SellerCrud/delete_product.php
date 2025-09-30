<?php

include('../confingfiles/connection.php');

if (isset($_GET['product_id'])) {

    $product_id = $_GET['product_id'];

    $sql = "DELETE FROM product WHERE product_id='$product_id' ";
    $stmt = $conn->prepare($sql);

    if ($stmt->execute()) {
        echo "Product Deleted successfully!";
        header('Location: ' . base_url('/SellerCrud/View_product.php'));
    } else {
        echo "Error: " . $stmt->error;
    }
}
