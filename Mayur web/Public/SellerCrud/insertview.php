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

    <!-- navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Mayur TV Palace</a>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="navbar-item">
                        <a class="navbar-brand" aria-current="page" href="../Home.html">Home</a>
                    </li>
                    <li class="navbar-item">
                        <a class="navbar-brand" href="./insertview.php">Insert</a>
                    </li>
                    <li class="navbar-item">
                        <a class="navbar-brand" href="./edit_product.php">Update</a>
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

    <!-- form css -->
    <style>
        .container {
            position: relative;
            max-width: 400px;
            height: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(6, 90, 139, 1);
        }

        h1 {
            font-family: "Times New Roman", Times, serif;
            font-size: 30px;
            margin-inline-start: 5px;
        }

        nav {
            background-color: maroon;
        }

        .btn {
            margin-inline-start: 100px;

        }

        .navbar-brand {
            color: white;
        }
    </style>
</head>

<body>
    <div class="d-flex align-items-center justify-content-end vh-100">
        <div class="container">
            <h1 class="text-center">Insert Product</h1>
            <hr>
            <form action="../SellerCrud/insert_product.php" method="post" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="pname" class="form-label">Product Name</label>
                    <input type="text" class="form-control" id="pname" name="pname" placeholder="Enter Product Name"
                        required>
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description"
                        placeholder="Enter Product description" required></textarea>
                </div>
                <div class="mb-3">
                    <label for="price" class="form-label">Product Price</label>
                    <input type="text" class="form-control" id="price" name="price" placeholder="Enter Product Price"
                        required>
                </div>
                <div class="mb-3">
                    <label for="product_img" class="form-label">Product image</label>
                    <input type="file" class="form-control" name="product_img" id="product_img">
                </div>
                <button type="submit" name="add" class="btn btn-primary">Add Product</button>
            </form>

        </div>
    </div>

</body>

</html>