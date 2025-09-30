<?php

include('./confingfiles/connection.php');

session_start();
if (isset($_POST['submit'])) {
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $user_role = $_POST['user_role'];

    $sql = "INSERT INTO persons (fname,lname, email, password,user_role) VALUES (?, ?, ?,?,?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $fname, $lname, $email, $hashed_password, $user_role);
    $result = $stmt->execute();
    if ($result) {
        echo "<script>alert('Registration successful! Please login.'); window.location='loginView.php';</script>";
        exit();
    } else {
        echo "<script>alert('Error: Could not register user.');</script>";
    }

    $stmt->close();
    mysqli_close($conn);
}
