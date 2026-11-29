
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
<!-- Agriculture UI styling -->
<style>
/* Agriculture theme: colors and typography */
:root{--farm-green:#285c38;--farm-dark:#193d28;--farm-leaf:#ecf3e5;--farm-cream:#f8f6ee;--farm-gold:#c5a55c;--bs-success:#285c38;--bs-success-rgb:40,92,56;--bs-primary:#285c38;--bs-primary-rgb:40,92,56;--bs-body-color:#283d2d;--bs-border-color:#dce5d5;}
body{background:radial-gradient(ellipse at top right,#e9efdc 0,transparent 55%),var(--farm-cream)!important;color:#283d2d;font-family:system-ui,-apple-system,"Segoe UI",sans-serif;line-height:1.65;min-height:100vh;}
h1,h2,h3,h4,h5,h6{color:var(--farm-dark);font-weight:700;line-height:1.25;letter-spacing:-.025em;}
h1,h2{font-family:Georgia,"Times New Roman",serif;}h2{margin-bottom:1.4rem;}
a{color:var(--farm-green);}a:hover{color:var(--farm-dark);}
.text-success,.product-price,.price,.section-title{color:var(--farm-green)!important;}.text-muted,.text-secondary{color:#667461!important;}
/* Navigation */
.navbar.bg-dark{background:var(--farm-dark)!important;border-bottom:3px solid var(--farm-gold);padding:1rem 0;box-shadow:0 4px 20px #193d2812;}
.navbar>.container-fluid{max-width:1240px;padding-inline:24px;}.navbar-brand{font-weight:700;letter-spacing:.02em;}.navbar-brand img{border-radius:12px;}
.navbar .nav-link{color:#edf3e7;padding:.6rem .85rem!important;border-radius:9px;}.navbar .nav-link:hover,.navbar .nav-link.active{background:#ffffff15;color:#fff;}.navbar-toggler{border-color:#ffffff60;}
.dropdown-menu{border:1px solid #dce5d5;border-radius:14px;padding:.5rem;box-shadow:0 12px 32px #193d281a;}.dropdown-item{border-radius:8px;padding:.6rem .8rem;}.dropdown-item:hover,.dropdown-item:focus{background:var(--farm-leaf);color:var(--farm-dark);}
/* Cards and product layouts */
.card,.order-card,.info-card,.feature-card,.product-slide,.total-box{border:1px solid #dce5d5!important;border-radius:20px!important;background:#fffefb;box-shadow:0 6px 24px #193d280a!important;overflow:hidden;}
.card-body{padding:1.6rem;}.card-title{margin-bottom:.8rem;}.card-text{color:#63705d;}.card img.img-fluid,.card .product-img{height:100%;min-height:250px;object-fit:cover;}.card .rounded-start,.product-img{border-radius:0!important;}
.product-item{background:#f5f8ef!important;border-color:#e0e8d7!important;border-radius:12px!important;}.product-price,.price{font-weight:750;font-size:1.5rem;}.product-info{padding:2rem;}.product-slide{min-height:0;}.product-image{height:380px;object-fit:cover;}.carousel-container{max-width:1000px;margin:36px auto;}.carousel-control-prev-icon,.carousel-control-next-icon{background-color:var(--farm-dark);box-shadow:0 3px 12px #0002;}.carousel-indicators button{background-color:var(--farm-green)!important;}.carousel-indicators{margin-bottom:.7rem;}.total-box{border-top:4px solid var(--farm-gold)!important;padding:2rem;}.order-card{border-left:4px solid var(--farm-green)!important;}
/* Buttons and inputs */
.btn{border-radius:10px;padding:.65rem 1.1rem;font-weight:600;transition:background-color .18s,box-shadow .18s;}.btn-success,.btn-primary{--bs-btn-bg:#285c38;--bs-btn-border-color:#285c38;--bs-btn-hover-bg:#193d28;--bs-btn-hover-border-color:#193d28;--bs-btn-active-bg:#193d28;--bs-btn-active-border-color:#193d28;--bs-btn-disabled-bg:#285c38;--bs-btn-disabled-border-color:#285c38;--bs-btn-focus-shadow-rgb:40,92,56;}.btn-secondary{--bs-btn-bg:#68715b;--bs-btn-border-color:#68715b;--bs-btn-hover-bg:#505945;--bs-btn-hover-border-color:#505945;}.btn-danger{--bs-btn-bg:#ab493c;--bs-btn-border-color:#ab493c;--bs-btn-hover-bg:#913d32;--bs-btn-hover-border-color:#913d32;}
.form-control,.form-select{background-color:#fffefb;border:1px solid #ccd8c3;border-radius:10px;padding:.75rem .9rem;color:#283d2d;}.form-control:focus,.form-select:focus{border-color:#719568;box-shadow:0 0 0 .22rem #285c3818;background-color:#fff;}.form-label,label{font-weight:600;color:#3d5237;}textarea.form-control{min-height:110px;}.badge{border-radius:7px;padding:.5rem .75rem;font-weight:600;}.alert{border-radius:12px;}.alert-info,.alert-secondary{background:#edf3e5;border-color:#dce5cf;color:#3d5533;}
/* Store profile and information pages */
section.bg-secondary{background:linear-gradient(120deg,#e3ecd7,#f1edda)!important;padding-block:2.5rem!important;border-bottom:1px solid #d4dfc7;}.card-img-top[src="profilepic.png"]{max-height:180px;object-fit:contain;background:var(--farm-leaf);padding:1.4rem;}.border-secondary.text-center.p-5{border:2px dashed #a1b68b!important;background:#f1f6e9;}.hero{background:radial-gradient(ellipse at top right,#547342 0,transparent 60%),var(--farm-dark);padding:90px 24px;border-bottom:5px solid var(--farm-gold);}.hero h1{color:#fffbea;}.hero .lead{color:#e2e9d6;}.bg-white{background:#fffefb!important;}.list-group-item{background:transparent;border-color:#e3e9db;}footer,footer.bg-dark{background:var(--farm-dark)!important;color:#f6f3e5;border-top:3px solid var(--farm-gold);}.page-title{margin-bottom:2rem;}
/* Add product page */
body.farm-products>.container.mt-5{max-width:760px;background:#fffefb;border:1px solid #dce5d5;border-top:5px solid var(--farm-green);padding:2.5rem;border-radius:20px;margin-bottom:3rem;box-shadow:0 8px 30px #193d280a;}
/* Login, registration and change name */
body.farm-auth{padding:32px 16px;background:radial-gradient(ellipse at 10% 20%,#56763e77,transparent 55%),linear-gradient(135deg,#193d28,#315934 55%,#768454)!important;}.farm-auth .container{max-width:460px;width:100%;padding:0;margin:0 auto;}.form-box{max-width:460px;padding:38px;background:#fffefb;border:1px solid #dce5d5;border-top:5px solid var(--farm-gold);border-radius:22px;box-shadow:0 20px 60px #102d2740;}.form-box h2{font-size:2.2rem;color:var(--farm-dark);}.form-box input,.form-box select,.farm-name input{background:#f7f9f2;border:1px solid #d2ddc8;border-radius:10px;padding:13px 15px;}.form-box input:focus,.form-box select:focus{border-color:#719568;box-shadow:0 0 0 3px #285c3818;}.form-box button,.farm-name button{background:var(--farm-green);border-radius:10px;font-weight:600;}.form-box button:hover,.farm-name button:hover{background:var(--farm-dark);}.form-box p a{color:var(--farm-green);font-weight:600;}.farm-name form{background:#fffefb;border:1px solid #dce5d5;border-top:5px solid var(--farm-gold);border-radius:22px;box-shadow:0 16px 50px #193d2820;}.farm-name .close-btn{color:#68715b;}
/* Responsive spacing */
@media(max-width:767px){.navbar>.container-fluid{padding-inline:16px;}.navbar-nav{padding-top:12px;}.card-body,.product-info{padding:1.25rem;}.product-image{height:260px;}.card img.img-fluid,.card .product-img{height:240px;min-height:0;width:100%;}.hero{padding:60px 20px;}.form-box{padding:28px 22px;}.farm-products>.container.mt-5{width:calc(100% - 24px);padding:1.5rem;}h1{font-size:2.25rem;}.total-box{padding:1.5rem;}}
@media(prefers-reduced-motion:reduce){*{transition:none!important;scroll-behavior:auto!important;}}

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

Dashboard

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
