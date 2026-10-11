<?php

session_start();

require_once "config.php";


if(!isset($_SESSION['email'])){
header("Location:index.php");
exit();
}



$email=$_SESSION['email'];


// get seller id

$getUser=mysqli_query($conn,
"SELECT id FROM users WHERE email='$email'");

$user=mysqli_fetch_assoc($getUser);

$seller_id=$user['id'];





// SAVE PRODUCT

if(isset($_POST['save'])){


$name=$_POST['product_name'];

$description=$_POST['description'];

$price=$_POST['price'];

////////image 
$image = trim($_POST['image']);

if(isset($_FILES['upload_image']) && $_FILES['upload_image']['error'] == 0){

    $extension = pathinfo($_FILES["upload_image"]["name"], PATHINFO_EXTENSION);

    $filename = uniqid() . "." . $extension;

    $target = "uploads/" . $filename;

    move_uploaded_file($_FILES["upload_image"]["tmp_name"], $target);

    $image = $target;
}


mysqli_query($conn,

"INSERT INTO products

(seller_id,product_name,description,price,image)

VALUES

('$seller_id',
'$name',
'$description',
'$price',
'$image')"

);



header("Location:seller.php");

exit();

}




?>

<!DOCTYPE html>
<html>

<head>

<title>Add Product</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

</head>


<body>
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

<div class="container mt-5">


<h2>Add Product</h2>


<form method="POST" enctype="multipart/form-data">


<label>
Product Name
</label>

<input type="text"
name="product_name"
class="form-control"
required>



<label class="mt-3">
Description
</label>

<textarea
name="description"
class="form-control"
required></textarea>



<label class="mt-3">
Price
</label>


<input type="number"
name="price"
class="form-control"
required>



<label class="mt-3">
Image URL
</label>


<input type="text"
name="image"
class="form-control">

<!--image upload-->
<label class="mt-3">
Upload Image 
</label>

<input
type="file"
name="upload_image"
class="form-control"
accept="image/*">

<!---->

<button name="save"
class="btn btn-success mt-3">

Save Product

</button>


</form>


</div>


</body>

</html>