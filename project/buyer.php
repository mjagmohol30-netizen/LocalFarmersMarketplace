<?php

session_start();
require_once "config.php";

if(!isset($_SESSION['email'])){
    header("Location: index.php");
    exit();
}


// Profile page
if ($_SESSION['role'] == "buyer") {
    $profilePage = "buyer.php";
} else {
    $profilePage = "seller.php";
}


// GET ALL SELLER PRODUCTS
$productQuery = mysqli_query($conn, "

    SELECT 
        products.*,
        users.name AS seller_name

    FROM products

    INNER JOIN users
    ON products.seller_id = users.id

    WHERE users.role = 'seller'

    ORDER BY products.created_at DESC

    LIMIT 3

");

?>

<!--all products card -->
<?php

$allProducts = mysqli_query($conn, "

SELECT
products.*,
users.name AS seller_name

FROM products

INNER JOIN users
ON users.id = products.seller_id

WHERE users.role='seller'
AND products.status='available'

ORDER BY created_at DESC

");

?>


<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Buyer</title>

    <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
    rel="stylesheet">

    <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js">
    </script>


    <style>

        body{
            background-color:#f5f5f5;
        }


        .carousel-container{

            max-width:900px;

            margin:40px auto;

        }


        .product-slide{

            background:white;

            min-height:500px;

            border-radius:15px;

            overflow:hidden;

        }


        .product-image{

            width:100%;

            height:350px;

            object-fit:cover;

        }


        .product-info{

            padding:25px;

        }


        .product-price{

            font-size:25px;

            font-weight:bold;

            color:green;

        }


        .carousel-control-prev,
        .carousel-control-next{

            width:8%;

        }


        .carousel-control-prev-icon,
        .carousel-control-next-icon{

            background-color:black;

            border-radius:50%;

            padding:20px;

        }


        .carousel-indicators button{

            background-color:black !important;

        }

    </style>

</head>


<body>


<!--navbar-->
<?php

// Make sure session is started
if(session_status() == PHP_SESSION_NONE){
    session_start();
}


// Decide profile page
if(isset($_SESSION['role']) && $_SESSION['role'] == "buyer"){

    $profilePage = "buyer.php";

}else{

    $profilePage = "seller.php";

}

?>


<nav class="navbar navbar-expand-lg bg-dark navbar-dark">

<div class="container-fluid">


<!-- LOGO -->

<a class="navbar-brand" href="<?= $profilePage ?>">

<img 
src="logo.png"
alt="Logo"
style="width:40px;"
class="rounded-pill">
<strong>Local Farmers Marketplace</strong>
</a>



<!-- HAMBURGER -->

<button 
class="navbar-toggler"
type="button"
data-bs-toggle="collapse"
data-bs-target="#navbarMenu">

<span class="navbar-toggler-icon"></span>

</button>




<div class="collapse navbar-collapse" id="navbarMenu">


<ul class="navbar-nav ms-auto">



<?php if($_SESSION['role']=="buyer"){ ?>



<!-- BUYER CART -->

<li class="nav-item dropdown">


<a 
class="nav-link dropdown-toggle"
href="#"
role="button"
data-bs-toggle="dropdown">


<img
src="cart.png"
style="width:40px;"
class="rounded-pill">

</a>



<ul class="dropdown-menu dropdown-menu-end">


<li>

<a class="dropdown-item" href="cart.php">

My Cart

</a>

</li>


<li>

<a class="dropdown-item" href="buyers_orders.php">

My Orders

</a>

</li>


</ul>


</li>





<!-- BUYER PROFILE -->

<li class="nav-item">

<a class="nav-link" href="buyer.php">

Profile

</a>

</li>



<?php }else{ ?>




<!-- SELLER ORDERS -->

<li class="nav-item">

<a class="nav-link" href="seller_orders.php">

Orders

</a>

</li>



<!-- SELLER PROFILE -->

<li class="nav-item">

<a class="nav-link" href="seller.php">

Profile

</a>

</li>



<?php } ?>





<!-- CONTACT -->

<li class="nav-item">

<a class="nav-link" href="contact.php">

Contact Support

</a>

</li>




<!-- ABOUT -->

<li class="nav-item">

<a class="nav-link" href="about.php">

About

</a>

</li>





<!-- LOGOUT -->

<li class="nav-item">

<a class="nav-link" href="logout.php">


<img
src="logout.png"
style="width:40px;"
class="rounded-pill">


</a>

</li>
</ul>
</div>
</div>
</nav>
<!--nav end-->


<!-- BUYER CONTENT -->

<div class="container mt-4">

   <h1 class="text-center">
    Latest Products
</h1>

    <p class="text-center text-secondary">

        Browse products from our sellers

    </p>

</div>



<!-- PRODUCTS CAROUSEL -->

<div class="carousel-container">


<?php

if(mysqli_num_rows($productQuery) > 0){

?>


<div
id="productCarousel"
class="carousel slide"
data-bs-ride="carousel">


    <!-- CAROUSEL INDICATORS -->

    <div class="carousel-indicators">


        <?php

        $indicator = 0;

        mysqli_data_seek($productQuery, 0);

        while($row = mysqli_fetch_assoc($productQuery)){

        ?>


        <button

        type="button"

        data-bs-target="#productCarousel"

        data-bs-slide-to="<?= $indicator; ?>"

        class="<?= $indicator == 0 ? 'active' : ''; ?>"

        aria-label="Product <?= $indicator + 1; ?>">

        </button>


        <?php

            $indicator++;

        }

        ?>


    </div>



    <!-- CAROUSEL ITEMS -->

    <div class="carousel-inner">


    <?php


    mysqli_data_seek($productQuery, 0);


    $counter = 0;


    while($row = mysqli_fetch_assoc($productQuery)){


        $image = !empty($row['image'])
        ? $row['image']
        : "https://via.placeholder.com/800x400";


    ?>


        <div
        class="carousel-item <?= $counter == 0 ? 'active' : ''; ?>">


            <div class="product-slide shadow">


                <!-- PRODUCT IMAGE -->

                <img

                src="<?= htmlspecialchars($image); ?>"

                class="product-image"

                alt="<?= htmlspecialchars($row['product_name']); ?>">



                <!-- PRODUCT INFORMATION -->

                <div class="product-info">


                    <h2>

                        <?= htmlspecialchars($row['product_name']); ?>

                    </h2>


                    <p class="text-secondary mb-2">

                        Seller:

                        <strong>

                            <?= htmlspecialchars($row['seller_name']); ?>

                        </strong>

                    </p>


                    <p>

                        <?= nl2br(
                            htmlspecialchars(
                                $row['description']
                            )
                        ); ?>

                    </p>


                    <div class="product-price">

                        ₱<?= number_format(
                            $row['price'],
                            2
                        ); ?>

                    </div>

<!--carousel add cart-->
                    <div class="mt-3">

<form action="add_to_cart.php" method="POST">

    <input
        type="hidden"
        name="product_id"
        value="<?= $row['product_id']; ?>">

    <button
        type="submit"
        class="btn btn-success">

        Add to Cart

    </button>

</form>

</div>


                </div>


            </div>


        </div>


    <?php

        $counter++;

    }

    ?>


    </div>



    <!-- PREVIOUS BUTTON -->

    <button
    class="carousel-control-prev"
    type="button"
    data-bs-target="#productCarousel"
    data-bs-slide="prev">

        <span
        class="carousel-control-prev-icon">
        </span>

    </button>



    <!-- NEXT BUTTON -->

    <button
    class="carousel-control-next"
    type="button"
    data-bs-target="#productCarousel"
    data-bs-slide="next">

        <span
        class="carousel-control-next-icon">
        </span>

    </button>


</div>


<?php

}else{

?>


<div class="alert alert-secondary text-center">

    No seller products are available yet.

</div>


<?php

}

?>


</div>
<!--END OF CAROUSEL-->

<div class="container mt-5">

<h2 class="mb-4">
All Products
</h2>

<div class="row">

<?php

while($row = mysqli_fetch_assoc($allProducts)){

$image = !empty($row['image'])
? $row['image']
: "https://via.placeholder.com/400";

?>

<div class="col-lg-6 mb-4">

<div class="card shadow h-100">

<div class="row g-0">

<div class="col-md-4">

<img
src="<?= $image ?>"
class="img-fluid rounded-start"
style="height:250px;width:100%;object-fit:cover;">

</div>

<div class="col-md-8">

<div class="card-body">

<h4>

<?= htmlspecialchars($row['product_name']) ?>

</h4>

<p>

<?= htmlspecialchars($row['description']) ?>

</p>

<p>

<strong>Seller:</strong>

<?= htmlspecialchars($row['seller_name']) ?>

</p>

<h5 class="text-success">

₱<?= number_format($row['price'],2) ?>

</h5>

<form action="add_to_cart.php" method="POST">

<input
type="hidden"
name="product_id"
value="<?= $row['product_id'] ?>">

<button
class="btn btn-success">

Add to Cart

</button>

</form>

</div>

</div>

</div>

</div>

</div>

<?php } ?>

</div>

</div>

</body>

</html>