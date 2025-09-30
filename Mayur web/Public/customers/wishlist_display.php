<?php
session_start();
include('../confingfiles/connection.php');


$person_id = $_SESSION['person_id'];

$stmt = $conn->prepare("
    SELECT w.wishlist_id AS wishlist_id, p.pname,p.description, p.price, p.product_img 
    FROM wishlist w 
    JOIN product p ON w.product_id = p.product_id 
    WHERE w.person_id=?
");
$stmt->bind_param("i", $person_id);
$stmt->execute();
$result = $stmt->get_result();
?>



<!DOCTYPE html>
<html>

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
    <title>My Wishlist</title>
    <style>
        nav {
            background-color: maroon;
        }

        .navbar-brand {
            color: white;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Welcome  <?php echo $_SESSION['email']; ?>!!!!</a>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="navbar-item">
                        <a class="navbar-brand" aria-current="page" href="./display.php">Home</a>
                    </li>
                    <li class="navbar-item">
                        <a class="navbar-brand" aria-current="page" href="wishlist_display.php">My Wishlist</a>
                    </li>            
                    <li class="navbar-item">
                        <a class="navbar-brand" aria-current="page" href="../logout.php">LogOut</a> 
                    </li>
                </ul>
            </div>
        </div>
    </nav>


    <div class="d-flex flex-row flex-wrap gap-5 my-5 justify-content-center">
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="card" style="width: 18rem;">
                <img src="../SellerCrud/uploads/<?php echo $row['product_img']; ?>" class="card-img-top" width="200px" height="200px">
                <div class="card-body">
                    <h5 class="card-title">Product Name : <?php echo $row['pname']; ?></h5>
                    <h5 class="card-title">Description : <?php echo $row['description']; ?></h5>
                    <h5 class="card-title">Price : $<?php echo $row['price']; ?></h5>
                    <a href="wishlist_remove.php?wishlist_id=<?php echo $row['wishlist_id']; ?>" class="btn btn-danger">Remove</a>
                </div>
            </div>
        <?php endwhile; ?>
    </div>


</body>

</html>