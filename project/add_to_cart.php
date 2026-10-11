<?php

session_start();
require_once "config.php";

$email = $_SESSION['email'];

$user = mysqli_fetch_assoc(

mysqli_query($conn,

"SELECT id FROM users
WHERE email='$email'")

);

$buyer = $user['id'];

$product = $_POST['product_id'];

$check = mysqli_query($conn,

"SELECT *

FROM cart

WHERE buyer_id='$buyer'

AND product_id='$product'");

if(mysqli_num_rows($check)>0){

mysqli_query($conn,

"UPDATE cart

SET quantity=quantity+1

WHERE buyer_id='$buyer'

AND product_id='$product'");

}else{

mysqli_query($conn,

"INSERT INTO cart

(buyer_id,product_id)

VALUES

('$buyer','$product')");

}

header("Location: buyer.php");

?>