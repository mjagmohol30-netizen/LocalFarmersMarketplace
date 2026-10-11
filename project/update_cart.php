<?php

session_start();
require_once "config.php";

$id = $_GET['id'];

$action = $_GET['action'];

if($action=="plus"){

mysqli_query($conn,

"UPDATE cart

SET quantity=quantity+1

WHERE cart_id='$id'");

}

if($action=="minus"){

mysqli_query($conn,

"UPDATE cart

SET quantity=quantity-1

WHERE cart_id='$id'

AND quantity>1");

}

header("Location:cart.php");

?>