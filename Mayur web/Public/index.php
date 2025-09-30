<?php

session_start();
include('./config.php');
// If user is logged in, show the home page with content based on their role
if (isset($_SESSION['email']) && isset($_SESSION['user_role'])) {
    $role = $_SESSION['user_role'];

    if ($role === 'Customer') {
        echo "<h1>Welcome, Consumer!</h1>";
        header('Location:'.base_url('./customers/display.php'));
    } elseif ($role === 'Seller') {
        echo "<h1>Welcome, Seller!</h1>";
             header('Location:'.base_url('./SellerCrud/View_product.php'));
    } elseif ($role === 'Admin') {
        echo "<h1>Welcome, Admin!</h1>";
        echo "<p>Admin Dashboard</p>";
    }
    echo "<br><a href='/Public/logout.php'>Logout</a>";
} else {
    header('Location:' . base_url('/loginView.php'));
    exit();
}
