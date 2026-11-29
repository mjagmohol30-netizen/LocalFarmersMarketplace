
<?php

session_start();
require_once "config.php";

$id = $_GET['id'];

$stmt = $conn->prepare(
    "DELETE FROM cart
    WHERE cart_id = ?"
);

$stmt->execute([$id]);

header("Location:cart.php");

?>
