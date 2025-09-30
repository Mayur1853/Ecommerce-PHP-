<?php

include('../confingfiles/connection.php');

session_start();

if (!isset($_SESSION['person_id'])) {
        die("Error: User not logged in.");
    }
    $person_id = $_SESSION['person_id'];

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'Seller') {
    die('Only sellers allowed');
}
$user_role = $_SESSION['user_role'];


if (isset($_FILES['product_img']) && isset($_POST['add'])) {

    


    // Get task data from form
    $pname = $_POST['pname'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $product_img = $_FILES['product_img'];


    $img_temp = $_FILES['product_img']['tmp_name'];

    $img_name = $_FILES['product_img']['name'];
    move_uploaded_file($img_temp, "./uploads/" . $img_name);


    $sql = "INSERT INTO product (pname, description, price, product_img, person_id) 
            VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("ssssi", $pname, $description, $price, $img_name, $person_id);

    // Execute
    if ($stmt->execute()) {
        echo "Product inserted successfully!";
        header('Location: ' . base_url('/SellerCrud/View_product.php'));
    } else {
        echo "Error: " . $stmt->error;
    }
}
