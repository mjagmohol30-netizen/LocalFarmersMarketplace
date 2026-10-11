<?php

session_start();
require_once "config.php";

if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

// Get buyer ID
$email = $_SESSION['email'];

$userQuery = mysqli_query($conn,
"SELECT id FROM users WHERE email='$email'");

$user = mysqli_fetch_assoc($userQuery);

$buyer_id = $user['id'];


// Get all cart items of this buyer
$cartQuery = mysqli_query($conn,

"SELECT
cart.*,
products.price

FROM cart

INNER JOIN products
ON cart.product_id = products.product_id

WHERE cart.buyer_id='$buyer_id'");


// Check if cart is empty
if(mysqli_num_rows($cartQuery) == 0){

    header("Location: cart.php");
    exit();

}


// Compute total
$total = 0;

while($row = mysqli_fetch_assoc($cartQuery)){

    $total += $row['price'] * $row['quantity'];

}


// Create order
mysqli_query($conn,

"INSERT INTO orders
(buyer_id, total)
VALUES
('$buyer_id','$total')");


// Get newly created order ID
$order_id = mysqli_insert_id($conn);


// Read the cart again
$cartQuery = mysqli_query($conn,

"SELECT
cart.*,
products.price

FROM cart

INNER JOIN products
ON cart.product_id = products.product_id

WHERE cart.buyer_id='$buyer_id'");


// Save each cart item into order_items
while($row = mysqli_fetch_assoc($cartQuery)){

    mysqli_query($conn,

    "INSERT INTO order_items
    (order_id, product_id, quantity, price)

    VALUES

    (
    '$order_id',
    '".$row['product_id']."',
    '".$row['quantity']."',
    '".$row['price']."'
    )");

}


// Empty the buyer's cart
mysqli_query($conn,

"DELETE FROM cart
WHERE buyer_id='$buyer_id'");


// Return to buyer page
header("Location: buyer.php");
exit();

?>