<?php

session_start();
require_once "config.php";

if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

// Get buyer ID
$email = $_SESSION['email'];

$stmt = $conn->prepare("
    SELECT id FROM users WHERE email = ?
");
$stmt->execute([$email]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header("Location: index.php");
    exit();
}

$buyer_id = $user['id'];


// Get all cart items of this buyer
$cartQuery = $conn->prepare("
    SELECT
        cart.*,
        products.price
    FROM cart
    INNER JOIN products
        ON cart.product_id = products.product_id
    WHERE cart.buyer_id = ?
");

$cartQuery->execute([$buyer_id]);

$cartItems = $cartQuery->fetchAll(PDO::FETCH_ASSOC);


// Check if cart is empty
if (count($cartItems) == 0) {

    header("Location: cart.php");
    exit();

}


// Compute total
$total = 0;

foreach ($cartItems as $row) {

    $total += $row['price'] * $row['quantity'];

}


// Create order and save order items
try {

    $conn->beginTransaction();

    // Create order
    $stmt = $conn->prepare("
        INSERT INTO orders (buyer_id, total)
        VALUES (?, ?)
    ");

    $stmt->execute([$buyer_id, $total]);


    // Get newly created order ID
    $order_id = $conn->lastInsertId();


    // Save each cart item into order_items
    $stmt = $conn->prepare("
        INSERT INTO order_items
        (order_id, product_id, quantity, price)
        VALUES (?, ?, ?, ?)
    ");

    foreach ($cartItems as $row) {

        $stmt->execute([
            $order_id,
            $row['product_id'],
            $row['quantity'],
            $row['price']
        ]);

    }


    // Empty the buyer's cart
    $stmt = $conn->prepare("
        DELETE FROM cart
        WHERE buyer_id = ?
    ");

    $stmt->execute([$buyer_id]);


    // Commit transaction
    $conn->commit();


    // Return to buyer page
    header("Location: buyer.php");
    exit();

} catch (PDOException $e) {

    $conn->rollBack();

    die("Order failed. Please try again.");

}

?>