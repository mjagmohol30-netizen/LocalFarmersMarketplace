<?php

session_start();
require_once "config.php";

if(!isset($_SESSION['email'])){
    header("Location:index.php");
    exit();
}

$email = $_SESSION['email'];

$userQuery = mysqli_query($conn,
"SELECT id FROM users
WHERE email='$email'");

$user = mysqli_fetch_assoc($userQuery);

$buyer_id = $user['id'];

?>
<?php

$cartQuery = mysqli_query($conn,

"SELECT

cart.*,

products.product_name,

products.description,

products.price,

products.image,

users.name AS seller_name

FROM cart

INNER JOIN products

ON cart.product_id = products.product_id

INNER JOIN users

ON products.seller_id = users.id

WHERE cart.buyer_id='$buyer_id'

ORDER BY cart.created_at DESC"

);

?>

<?php
// Profile page
if ($_SESSION['role'] == "buyer") {
    $profilePage = "buyer.php";
} else {
    $profilePage = "seller.php";
}
?>
<!--buyer cart-->
<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Cart</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
rel="stylesheet">

<script
src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js">
</script>

<style>

body{
    background:#f5f5f5;
}

.page-title{
    font-weight:bold;
    margin-bottom:30px;
}

.card{
    border:none;
    border-radius:15px;
}

.product-img{
    height:250px;
    width:100%;
    object-fit:cover;
    border-radius:15px 0 0 15px;
}

.price{
    color:green;
    font-size:22px;
    font-weight:bold;
}

.quantity-box{

    display:flex;

    align-items:center;

    gap:12px;

    margin-top:15px;

}

.quantity-box a{

    width:40px;

}

.total-box{

    background:white;

    padding:25px;

    border-radius:15px;

    box-shadow:0 0 15px rgba(0,0,0,.1);

}

</style>

</head>
<body>


<!-- NAVBAR -->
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

<div class="container py-5">

<h1 class="page-title text-center">

 My Shopping Cart

</h1>

<?php

$total = 0;

while($row = mysqli_fetch_assoc($cartQuery)){

$subtotal = $row['price'] * $row['quantity'];

$total += $subtotal;

?>

<!--Card-->

<div class="card shadow-lg mb-4">

<div class="row g-0">

<div class="col-md-4">

<img

src="<?= $row['image']; ?>"

class="product-img"

>

</div>

<div class="col-md-8">

<div class="card-body p-4">

<h3>

<?= htmlspecialchars($row['product_name']); ?>

</h3>

<p class="text-secondary">

Seller:

<strong>

<?= htmlspecialchars($row['seller_name']); ?>

</strong>

</p>

<p>

<?= htmlspecialchars($row['description']); ?>

</p>

<div class="price">

₱<?= number_format($row['price'],2); ?>

</div>

<div class="quantity-box">

<strong>Quantity</strong>

<a

href="update_cart.php?action=minus&id=<?= $row['cart_id']; ?>"

class="btn btn-outline-secondary">

-

</a>

<span class="fs-5">

<?= $row['quantity']; ?>

</span>

<a

href="update_cart.php?action=plus&id=<?= $row['cart_id']; ?>"

class="btn btn-outline-secondary">

+

</a>

</div>

<h5 class="mt-4">

Subtotal:

<span class="text-success">

₱<?= number_format($subtotal,2); ?>

</span>

</h5>

<a

href="remove_cart.php?id=<?= $row['cart_id']; ?>"

class="btn btn-danger mt-3"

onclick="return confirm('Remove this item from your cart?')">

Remove

</a>

</div>

</div>

</div>

</div>

<?php

}

?>

<div class="total-box text-end mt-4">

<h2>

Grand Total

</h2>

<h1 class="text-success">

₱<?= number_format($total,2); ?>

</h1>

<a

href="buyer.php"

class="btn btn-secondary">

Continue Shopping

</a>

<a

href="checkout.php"

class="btn btn-success">

Checkout

</a>

</div>
</body>
</html>