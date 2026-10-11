
<?php
session_start();
require_once "config.php";

if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

$role = $_SESSION['role'] ?? '';
$profilePage = ($role == "buyer") ? "buyer.php" : "seller.php";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>About Us | Farmers Marketplace</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f7f5;
        }

        .hero {
            background: linear-gradient(135deg, #198754, #146c43);
            color: white;
            padding: 80px 20px;
            text-align: center;
        }

        .hero h1 {
            font-weight: bold;
        }

        .section-title {
            color: #198754;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .info-card {
            border: none;
            border-radius: 15px;
            transition: 0.3s;
            height: 100%;
        }

        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }

        .feature-card {
            border: none;
            border-radius: 12px;
            height: 100%;
        }

        footer {
            background-color: #212529;
            color: white;
            padding: 25px;
            text-align: center;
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
<!---->


<!-- HERO SECTION -->
<section class="hero">

    <div class="container">

        <h1 class="display-5">
            About Local Farmers Marketplace
        </h1>

        <p class="lead mt-3">
            Connecting Local Farmers Directly to Buyers
        </p>

        <p>
            Supporting local agriculture, promoting fair trade,
            and creating opportunities for farmers and communities.
        </p>

    </div>

</section>


<!-- ABOUT THE SYSTEM -->
<section class="container py-5">

    <div class="row align-items-center g-4">

        <div class="col-lg-6">

            <h2 class="section-title">
                Who We Are
            </h2>

            <p>
                Farmers Marketplace is a web-based platform
                designed to connect local farmers and sellers
                directly with buyers.
            </p>

            <p>
                Our platform provides an accessible online
                marketplace where farmers can showcase their
                agricultural products, manage their listings,
                and receive orders from customers.
            </p>

            <p>
                By reducing the need for middlemen, the system
                aims to provide better selling opportunities
                for farmers while allowing buyers to discover
                affordable and locally available products.
            </p>

        </div>

        <div class="col-lg-6">

            <div class="card info-card shadow-sm">

                <div class="card-body p-4">

                    <h4 class="text-success">
                        Why Farmers Marketplace?
                    </h4>

                    <p>
                        Many local farmers face challenges
                        in reaching customers and marketing
                        their products.
                    </p>

                    <p>
                        Farmers Marketplace provides a digital
                        space where sellers and buyers can
                        connect more easily.
                    </p>

                    <p class="mb-0">
                        The platform promotes local businesses,
                        encourages agricultural development,
                        and supports community-based trade.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- MISSION AND VISION -->
<section class="container py-4">

    <div class="row g-4">

        <div class="col-md-6">

            <div class="card info-card shadow-sm">

                <div class="card-body p-4">

                    <h3 class="section-title">
                        Our Mission
                    </h3>

                    <p>
                        To provide local farmers and sellers
                        with an accessible digital marketplace
                        that helps them reach more customers,
                        promote their products, and improve
                        their opportunities for income.
                    </p>

                </div>

            </div>

        </div>

        <div class="col-md-6">

            <div class="card info-card shadow-sm">

                <div class="card-body p-4">

                    <h3 class="section-title">
                        Our Vision
                    </h3>

                    <p>
                        To build a supportive online community
                        where local farmers can grow their
                        businesses and buyers can conveniently
                        access agricultural products through
                        direct and transparent transactions.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- OBJECTIVES -->
<section class="container py-5">

    <h2 class="section-title text-center">
        Our Objectives
    </h2>

    <div class="card border-0 shadow-sm">

        <div class="card-body p-4">

            <ul class="list-group list-group-flush">

                <li class="list-group-item py-3">
                    Provide an online platform where farmers
                    can advertise and sell their products.
                </li>

                <li class="list-group-item py-3">
                    Allow buyers to browse available products
                    and place orders conveniently.
                </li>

                <li class="list-group-item py-3">
                    Reduce dependence on middlemen by
                    connecting farmers directly with buyers.
                </li>

                <li class="list-group-item py-3">
                    Help sellers manage their product listings
                    and monitor customer orders.
                </li>

                <li class="list-group-item py-3">
                    Support local agricultural businesses
                    and encourage community development.
                </li>

            </ul>

        </div>

    </div>

</section>


<!-- FEATURES -->
<section class="container pb-5">

    <h2 class="section-title text-center">
        Marketplace Features
    </h2>

    <div class="row g-4">

        <div class="col-md-4">

            <div class="card feature-card shadow-sm">

                <div class="card-body p-4 text-center">

                    <h4 class="text-success">
                        Seller Dashboard
                    </h4>

                    <p>
                        Sellers can add, edit, and delete
                        their products, manage store
                        descriptions, and view customer orders.
                    </p>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card feature-card shadow-sm">

                <div class="card-body p-4 text-center">

                    <h4 class="text-success">
                        Buyer Dashboard
                    </h4>

                    <p>
                        Buyers can explore products from
                        different sellers, view product
                        details, and add items to their carts.
                    </p>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card feature-card shadow-sm">

                <div class="card-body p-4 text-center">

                    <h4 class="text-success">
                        Order Tracking
                    </h4>

                    <p>
                        Buyers can view their order history
                        and check order statuses, while
                        sellers can manage order progress.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- SDG SECTION -->
<section class="bg-white py-5">

    <div class="container text-center">

        <h2 class="section-title">
            Supporting Sustainable Development Goal 1
        </h2>

        <h4 class="mb-3">
            No Poverty
        </h4>

        <p class="mx-auto" style="max-width: 800px;">
            Farmers Marketplace supports the objectives
            of Sustainable Development Goal 1: No Poverty,
            by aiming to create better economic opportunities
            for local farmers and small agricultural sellers.
        </p>

        <p class="mx-auto" style="max-width: 800px;">
            Through direct connections between sellers
            and buyers, the platform aims to help farmers
            reach more customers, reduce unnecessary
            intermediaries, and improve their potential
            income.
        </p>

    </div>

</section>


<!-- CALL TO ACTION -->
<section class="container py-5 text-center">

    <h2 class="section-title">
        Be Part of Our Marketplace
    </h2>

    <p>
        Support local farmers and discover products
        from sellers in your community.
    </p>

    <a href="<?= $profilePage ?>"
       class="btn btn-success btn-lg mt-2">

        Go to My Dashboard

    </a>

</section>


<!-- FOOTER -->
<footer>

    <div class="container">

        <p class="mb-1">
            &copy; <?= date("Y") ?> Farmers Marketplace
        </p>

        <small>
            Supporting Local Farmers and Sustainable Communities
        </small>

    </div>

</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
