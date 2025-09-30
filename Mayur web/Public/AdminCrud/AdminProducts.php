<?php

session_start();
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'Admin') {
    die("Access Denied: Only Admins can view this page.");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
    <title>Document</title>
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Mayur TV Palace</a>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="navbar-item">
                        <a class="navbar-brand" aria-current="page" href="../Home.html">Home</a>
                    </li>
                    <li class="navbar-item">
                        <a class="navbar-brand" href="../SellerCrud/insertview.php">Insert</a>
                    </li>
                    <li class="navbar-item">
                        <a class="navbar-brand" href="../SellerCrud/edit_product.php">Update</a>
                    </li>
                    <li class="navbar-item">
                        <a class="navbar-brand" href="./delete_product.php">Delete</a>
                    </li>
                    <li class="nav-item">
                        <a href="../logout.php" class="navbar-brand">Logout</a>
                    </li>
                </ul>
                <form class="d-flex" role="search">
                    <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" />
                    <button class="btn btn-primary" type="submit">Search</button>
                </form>
            </div>
        </div>
    </nav>

    <style>
        h1 {
            font-family: "Times New Roman", Times, serif;
            font-size: 30px;
            margin-inline-start: 5px;
        }

        nav {
            background-color: maroon;
        }

        .navbar-brand {
            color: white;
        }
    </style>
</head>

<body>
    <div class="container text-center">
        <table class="table my-5 table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Product ID</th>
                    <th>Product Name</th>
                    <th>Description</th>
                    <th>Price</th>
                    <th>Product Image</th>
                    <th>Seller Name</th>
                    <th>Seller Email</th>
                    <th>Operations</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include('../confingfiles/connection.php');

                // Fetch all products with seller info
                $sql = "SELECT 
            p.product_id,
            p.pname,
            p.description,
            p.price,
            p.product_img,
            s.fname AS seller_name,
            s.email AS seller_email,
            s.person_id AS seller_id
        FROM product p
        JOIN persons s ON p.person_id = s.person_id";

                $stmt = $conn->prepare($sql);
                $stmt->execute();
                $result = $stmt->get_result();

                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>" . $row["product_id"] . "</td>
                            <td>" . $row["pname"] . "</td>
                            <td>" . $row["description"] . "</td>
                            <td>" . $row["price"] . "</td>
                            <td><img src='../SellerCrud/uploads/" . $row["product_img"] . "' alt='User Photo' width='100' height='100' '></td>
                            <td>" . $row['seller_name'] . "</td>
                            <td>" . $row['seller_email'] . "</td>
                                <td><a href='./delete_product.php?product_id=" . $row["product_id"] . "' class='btn btn-danger'>Delete</a></td>
                        </tr>";
                }
                ?>

            </tbody>
        </table>
    </div>
</body>