<?php

require_once "config.php";

$id = $_GET['id'];

// Delete all order items that use this product
$stmt = $conn->prepare("
    DELETE FROM order_items
    WHERE product_id = ?
");
$stmt->execute([$id]);

// Now delete the product
$stmt = $conn->prepare("
    DELETE FROM products
    WHERE product_id = ?
");
$stmt->execute([$id]);

header("Location:seller.php");
exit();

?>