<?php

include('../confingfiles/connection.php');
session_start();

if (!isset($_SESSION['person_id'])) {
    header("Location: ".base_url('/loginView.php'));
}
$person_id = $_SESSION['person_id'];


$result = $conn->query("SELECT * FROM product");
?>
<!DOCTYPE html>
<html>

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
    <title>All Products</title>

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
                        <a class="navbar-brand" aria-current="page" href="./wishlist_display.php">My Wishlist</a>
                    </li>
                        <li class="navbar-item">
                            <a class="navbar-brand" aria-current="page" href="../logout.php">LogOut</a> 
                        </li>
                   
                </ul>
                <form class="d-flex flex-row" role="search">
                    <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" />
                    <button class="btn btn-primary" type="submit">Search</button>
                </form>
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
                    <form method="post" action="../customers/wishlist_add.php" style="display:inline;">
                        <input type="hidden" name="product_id" value="<?= $row['product_id'] ?>">
                        <button type="submit">Add to Wishlist</button>
                    </form>
                </div>
            </div>
        <?php endwhile; ?>
    </div>

</body>

</html>