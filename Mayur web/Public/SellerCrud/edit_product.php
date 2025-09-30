 <?php
    session_start();
    include('../confingfiles/connection.php');

    if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'Seller') {
        die('Only sellers allowed');
    }
    $user_role = $_SESSION['user_role'];


    $product_id = $_GET['product_id'];

    //get data for display data in the update form
    $sql = "SELECT * FROM  product WHERE product_id = $product_id";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    $pname = $row['pname'];
    $description = $row['description'];
    $price = $row['price'];
    $product_img = $row['product_img'];
    $img_name = $row['product_img'];

    if (isset($_FILES['product_img']) && isset($_POST['update'])) {

        if (!isset($_SESSION['person_id'])) {
            die("Error: User not logged in.");
        }
        $person_id = $_SESSION['person_id'];

        $pname = $_POST['pname'];
        $description = $_POST['description'];
        $price = $_POST['price'];


        if (!empty($_FILES['product_img']['name'])) {
            $img_name = $_FILES['product_img']['name'];
            $img_temp = $_FILES['product_img']['tmp_name'];
            move_uploaded_file($img_temp, "../SellerCrud/uploads/" . $img_name);
        } else {
            $img_name = $row['product_img']; 
        }


        $sql = "UPDATE product SET  pname = ?,  description= ?, price = ?, product_img = ? WHERE product_id= ? ";
        $stmt = $conn->prepare($sql);

        if ($stmt === false) {
            die("Prepare failed: " . $conn->error);
        }

        $stmt->bind_param("ssssi", $pname, $description, $price, $img_name, $product_id);

        if ($stmt->execute()) {
            echo "Product Updated successfully!";
            header('Location: ' . base_url('/SellerCrud/View_product.php'));
        } else {
            echo "Error: " . $stmt->error;
        }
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
             <h1 class="text-center">Update Product</h1>
             <hr>
             <form action="" method="post" enctype="multipart/form-data">
                 <input type="hidden" name="product_id" value="">
                 <div class="mb-3">
                     <label for="pname" class="form-label">Product Name</label>
                     <input type="text" class="form-control" id="pname" value="<?php echo $pname ?>" name="pname" placeholder="Enter Product Name"
                         required>
                 </div>
                 <div class="mb-3">
                     <label for="description" class="form-label">Description</label>
                     <textarea class="form-control" id="description" name="description"
                         placeholder="Enter Product description" required><?php echo $description ?></textarea>
                 </div>
                 <div class="mb-3">
                     <label for="price" class="form-label">Product Price</label>
                     <input type="text" class="form-control" value="<?php echo $price ?>" id="price" value="" name="price" placeholder="Enter Product Price"
                         required>
                 </div>
                 <div class="mb-3">
                     <label for="product_img" class="form-label">Product image</label>
                     <input type="file" class="form-control" name="product_img" id="product_img">
                     <input type="hidden" class="form-control" name="img_name" id="img_name" value="<?php echo $img_name ?>">
                     <img src="<?php echo "uploads/" . $product_img ?>"
                         height="100px" width="100px" style="border-radius: 10px; " alt="">
                 </div>
                 <button type="submit" name="update" class="btn btn-warning">Update Product</button>
             </form>

         </div>
     </div>

 </body>