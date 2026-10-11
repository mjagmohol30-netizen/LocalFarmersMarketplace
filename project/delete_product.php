<?php

require_once "config.php";

$id = $_GET['id'];

// Delete all order items that use this product
mysqli_query($conn,
"DELETE FROM order_items
WHERE product_id='$id'");

// Now delete the product
mysqli_query($conn,
"DELETE FROM products
WHERE product_id='$id'");

header("Location:seller.php");
exit();

?>