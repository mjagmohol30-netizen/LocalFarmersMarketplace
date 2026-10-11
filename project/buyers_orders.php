
<?php
session_start();
require_once "config.php";

if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

// GET BUYER ID
$email = $_SESSION['email'];

$stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);

$userQuery = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($userQuery);

if (!$user) {
    header("Location: index.php");
    exit();
}

$buyer_id = (int) $user['id'];

// PROFILE PAGE
$profilePage = ($_SESSION['role'] ?? '') == "buyer"
    ? "buyer.php"
    : "seller.php";

// GET BUYER ORDERS
$orderQuery = mysqli_query($conn, "

    SELECT
        order_id,
        created_at

    FROM orders

    WHERE buyer_id = '$buyer_id'

    ORDER BY created_at DESC

");

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Orders</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <style>
        body {
            background-color: #f5f6f8;
        }

        .order-card {
            border: none;
            border-radius: 12px;
        }

        .product-item {
            background-color: #fafafa;
        }
    </style>

</head>

<body>

<!-- NAVBAR -->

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
            data-bs-target="#navbarMenu"
            aria-controls="navbarMenu"
            aria-expanded="false"
            aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav ms-auto">

                <?php if (($_SESSION['role'] ?? '') == "buyer") { ?>

                    <!-- BUYER CART -->

                    <li class="nav-item dropdown">

                        <a
                            class="nav-link dropdown-toggle"
                            href="#"
                            role="button"
                            data-bs-toggle="dropdown">

                            <img
                                src="cart.png"
                                alt="Cart"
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

                <?php } else { ?>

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
                            alt="Logout"
                            style="width:40px;"
                            class="rounded-pill">

                    </a>

                </li>

            </ul>

        </div>

    </div>

</nav>


<!-- BUYER ORDERS -->

<div class="container my-5">

    <h2 class="fw-bold mb-4">My Orders</h2>

    <?php if (mysqli_num_rows($orderQuery) > 0) { ?>

        <?php while ($order = mysqli_fetch_assoc($orderQuery)) { ?>

            <?php

            $order_id = (int) $order['order_id'];

            // GET PRODUCTS IN THIS CHECKOUT

            $itemQuery = mysqli_query($conn, "

                SELECT
                    products.product_name,
                    users.name AS seller_name,
                    order_items.quantity,
                    order_items.price,
                    (order_items.quantity * order_items.price) AS subtotal

                FROM order_items

                INNER JOIN products
                ON order_items.product_id = products.product_id

                INNER JOIN users
                ON products.seller_id = users.id

                WHERE order_items.order_id = '$order_id'

            ");

            // GET INDIVIDUAL SELLER STATUSES

            $sellerStatusQuery = mysqli_query($conn, "

                SELECT
                    users.name AS seller_name,
                    seller_order_status.status,
                    seller_order_status.status_description

                FROM seller_order_status

                INNER JOIN users
                ON seller_order_status.seller_id = users.id

                WHERE seller_order_status.order_id = '$order_id'

                ORDER BY seller_order_status.seller_id ASC

            ");

            $total = 0;

            ?>

            <div class="card order-card shadow-sm mb-4">

                <div class="card-body p-4">

                    <!-- ORDER HEADER -->

                    <h4 class="fw-bold mb-2">

                        Order #<?= $order_id; ?>

                    </h4>

                    <p class="text-muted">

                        Date:
                        <?= htmlspecialchars($order['created_at']); ?>

                    </p>

                    <hr>

                    <!-- PRODUCTS -->

                    <h5 class="mb-3">Products Ordered</h5>

                    <?php while ($item = mysqli_fetch_assoc($itemQuery)) { ?>

                        <?php
                        $total += (float) $item['subtotal'];
                        ?>

                        <div class="product-item border rounded p-3 mb-3">

                            <strong>

                                <?= htmlspecialchars($item['product_name']); ?>

                            </strong>

                            <br>

                            <span class="text-muted">
                                Seller:
                                <?= htmlspecialchars($item['seller_name']); ?>
                            </span>

                            <br>

                            Quantity:
                            <?= (int) $item['quantity']; ?>

                            <br>

                            Subtotal:

                            <span class="text-success fw-bold">

                                ₱<?= number_format($item['subtotal'], 2); ?>

                            </span>

                        </div>

                    <?php } ?>

                    <!-- TOTAL -->

                    <h5 class="mt-3">

                        Total:

                        <span class="text-success fw-bold">

                            ₱<?= number_format($total, 2); ?>

                        </span>

                    </h5>

                    <hr>

                    <!-- INDIVIDUAL STORE STATUSES -->

                    <h5 class="fw-bold mb-3">
                        Store Order Status
                    </h5>

                    <?php if (mysqli_num_rows($sellerStatusQuery) > 0) { ?>

                        <?php while ($seller = mysqli_fetch_assoc($sellerStatusQuery)) { ?>

                            <?php

                            $status = $seller['status'];

                            $badge = "secondary";

                            if ($status == "Pending") {
                                $badge = "warning";
                            }
                            elseif ($status == "Preparing") {
                                $badge = "info";
                            }
                            elseif ($status == "Packed") {
                                $badge = "primary";
                            }
                            elseif ($status == "Out for Delivery") {
                                $badge = "primary";
                            }
                            elseif ($status == "Delivered") {
                                $badge = "success";
                            }
                            elseif ($status == "Cancelled") {
                                $badge = "danger";
                            }

                            ?>

                            <div class="border rounded p-3 mb-3">

                                <h6 class="fw-bold">

                                    Store:
                                    <?= htmlspecialchars($seller['seller_name']); ?>

                                </h6>

                                <p class="mb-2">

                                    Status:

                                    <span class="badge bg-<?= $badge; ?>">

                                        <?= htmlspecialchars($status); ?>

                                    </span>

                                </p>

                                <p class="mb-0">

                                    <strong>Seller Update:</strong>

                                    <br>

                                    <?= nl2br(htmlspecialchars(
                                        $seller['status_description'] ?? ''
                                    )); ?>

                                </p>

                            </div>

                        <?php } ?>

                    <?php } else { ?>

                        <div class="alert alert-warning">

                            No seller status records found for this order.

                        </div>

                    <?php } ?>

                </div>

            </div>

        <?php } ?>

    <?php } else { ?>

        <div class="alert alert-info">

            You haven't placed any orders yet.

        </div>

    <?php } ?>

</div>


<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js">
</script>

</body>
</html>
