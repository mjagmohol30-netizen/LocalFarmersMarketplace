
<?php
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

// Determine user role
$role = $_SESSION['role'] ?? 'buyer';

if ($role == "buyer") {
    $profilePage = "buyer.php";
    $ordersPage = "buyers_orders.php";
} else {
    $profilePage = "seller.php";
    $ordersPage = "seller_orders.php";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Contact Support - Farmers Marketplace</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</head>

<body class="bg-light">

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
<!---->

<!-- CONTACT SUPPORT CONTENT -->

<div class="container my-5">

    <div class="text-center mb-5">

        <h1 class="fw-bold">Contact Support</h1>

        <p class="text-muted">
            We're here to help you with your Farmers Marketplace experience.
        </p>

    </div>


    <div class="card shadow-sm border-0">

        <div class="card-body p-4 p-md-5">

            <h3 class="mb-3">How Can We Help You?</h3>

            <p>
                Welcome to Farmers Marketplace Support!
                Our goal is to provide a convenient and reliable
                platform where local farmers and buyers can
                connect directly.
            </p>

            <p>
                If you experience difficulties while using our
                marketplace, our support team is here to
                provide guidance and assistance.
            </p>

            <hr class="my-4">


            <h4>Account Assistance</h4>

            <p>
                If you encounter problems accessing your account,
                updating your profile, or managing your
                information, please contact our support team
                for assistance.
            </p>


            <h4>Orders and Purchases</h4>

            <p>
                Buyers who have questions about their orders,
                purchased products, or order status may
                contact support for guidance.
            </p>


            <h4>Seller Assistance</h4>

            <p>
                Sellers who experience difficulties adding,
                editing, or managing their products can
                request assistance from our support team.
            </p>


            <h4>Technical Concerns</h4>

            <p>
                If you experience errors, unexpected behavior,
                or other technical issues while using
                Farmers Marketplace, please report the
                problem so it can be reviewed.
            </p>

            <hr class="my-4">


            <h3>Contact Information</h3>

            <p>
                For questions, concerns, or suggestions,
                you may reach our support team through
                the following contact information.
            </p>

            <p>
                <strong>Email:</strong>
                mjagmohol30@gmail.com
            </p>

            <p>
                <strong>Phone:</strong>
               TNT: 09097876042
            </p>

            <p>
                <strong>Location:</strong>
                Philippines
            </p>

            <hr class="my-4">

            <h4>Our Commitment</h4>

            <p>
                Farmers Marketplace is committed to creating
                a safe, accessible, and user-friendly online
                marketplace that supports local farmers
                and provides buyers with convenient access
                to agricultural products.
            </p>

            <p class="mb-0">
                Thank you for being part of Farmers Marketplace!
            </p>

        </div>

    </div>

</div>


<!-- FOOTER -->

<footer class="bg-dark text-white text-center py-4 mt-5">

    <p class="mb-1">
        Farmers Marketplace
    </p>

    <small>
        &copy; <?= date("Y") ?> Farmers Marketplace.
        All Rights Reserved.
    </small>

</footer>

</body>
</html>
