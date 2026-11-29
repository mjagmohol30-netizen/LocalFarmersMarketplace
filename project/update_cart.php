
<?php

session_start();
require_once "config.php";

$id = $_GET['id'];

$action = $_GET['action'];

if($action=="plus"){

$stmt = $conn->prepare(

"UPDATE cart

SET quantity=quantity+1

WHERE cart_id=?"

);

$stmt->execute([$id]);

}

if($action=="minus"){

$stmt = $conn->prepare(

"UPDATE cart

SET quantity=quantity-1

WHERE cart_id=?

AND quantity>1"

);

$stmt->execute([$id]);

}

header("Location:cart.php");

?>
