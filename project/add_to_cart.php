
<?php

session_start();
require_once "config.php";

$email = $_SESSION['email'];

$stmt = $conn->prepare(
    "SELECT id FROM users
    WHERE email = ?"
);
$stmt->execute([$email]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

$buyer = $user['id'];

$product = $_POST['product_id'];

$check = $conn->prepare(
    "SELECT *
    FROM cart
    WHERE buyer_id = ?
    AND product_id = ?"
);
$check->execute([$buyer, $product]);

if ($check->rowCount() > 0) {

    $stmt = $conn->prepare(
        "UPDATE cart
        SET quantity = quantity + 1
        WHERE buyer_id = ?
        AND product_id = ?"
    );
    $stmt->execute([$buyer, $product]);

} else {

    $stmt = $conn->prepare(
        "INSERT INTO cart
        (buyer_id, product_id)
        VALUES (?, ?)"
    );
    $stmt->execute([$buyer, $product]);

}

header("Location: buyer.php");

?>
