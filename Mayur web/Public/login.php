<?php

include('./confingfiles/connection.php');

session_start();
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format";
        exit();
    }

    $sql = "SELECT * from persons WHERE email='" . $email . "' ";
    $result = mysqli_query($conn, $sql);


    if (mysqli_num_rows($result) === 1) {
        $data = mysqli_fetch_assoc($result);
        $stored_hash = $data['password'];

        if (password_verify($password, $stored_hash)) {
            $_SESSION['email'] = $data['email'];
            $_SESSION['person_id'] = $data['person_id'];
             $_SESSION['user_role'] = $data['user_role'];
            if ($data['user_role'] == 'Admin' ) {
                header("Location:". base_url('./AdminCrud/AdminProducts.php'));
            } elseif($data['user_role'] == 'Seller') {
                header("Location:". base_url('./SellerCrud/View_product.php'));
            }else{
                header("Location: ". base_url('./customers/display.php'));

            }
            exit;
        } else {
            echo "Invalid password.";
        }
    } else {
        echo "User not found.";
    }
}




// if ($result->num_rows == 1) {
    //     $user = $result->fetch_assoc();
    //     if (password_verify($password, $user['password'])) {
    //         $_SESSION['id'] = $user['id'];
    //         $_SESSION['name'] = $user['name'];
    //         $_SESSION['role'] = $user['role'];
    //         if ($user['role'] == 'Seller' || $user['role'] == 'Admin' ) {
    //             header("Location: seller/View_product.php");
    //         } else {
    //             header("Location: customers/display.php");
    //         }
    //         exit;
    //     } else {
    //         echo "Invalid password!";
    //     }
    // } else {
    //     echo "No user found!";
    // }
