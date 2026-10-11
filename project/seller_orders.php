
<?php
session_start();
require_once "config.php";

// CHECK LOGIN
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

// SELLER ONLY
if (($_SESSION['role'] ?? '') !== 'seller') {
    header("Location: buyer.php");
    exit();
}

// GET SELLER ID
$email = $_SESSION['email'];

$stmt = mysqli_prepare($conn, "
    SELECT id
    FROM users
    WHERE email = ? AND role = 'seller'
");

mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);

$userQuery = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($userQuery);

if (!$user) {
    header("Location: index.php");
    exit();
}

$seller_id = (int) $user['id'];

// UPDATE SELLER'S OWN ORDER STATUS
if (isset($_POST['updateStatus'])) {

    $order_id = (int) ($_POST['order_id'] ?? 0);
    $status = $_POST['status'] ?? '';
    $description = trim($_POST['description'] ?? '');

    $allowed = [
        'Pending',
        'Preparing',
        'Packed',
        'Out for Delivery',
        'Delivered',
        'Cancelled'
    ];

    if (!in_array($status, $allowed, true)) {
        exit("Invalid order status.");
    }

    $stmt = mysqli_prepare($conn, "
        UPDATE seller_order_status
        SET status = ?, status_description = ?
        WHERE order_id = ? AND seller_id = ?
    ");

    mysqli_stmt_bind_param(
        $stmt,
        "ssii",
        $status,
        $description,
        $order_id,
        $seller_id
    );

    mysqli_stmt_execute($stmt);

    header("Location: seller_orders.php");
    exit();
}

// GET ORDERS CONTAINING THIS SELLER'S PRODUCTS
$orderQuery = mysqli_prepare($conn, "

    SELECT
        orders.order_id,
        orders.created_at,
        users.name AS buyer_name,
        seller_order_status.status,
        seller_order_status.status_description

    FROM seller_order_status

    INNER JOIN orders
    ON seller_order_status.order_id = orders.order_id

    INNER JOIN users
    ON orders.buyer_id = users.id

    WHERE seller_order_status.seller_id = ?

    ORDER BY orders.created_at DESC

");

mysqli_stmt_bind_param($orderQuery, "i", $seller_id);
mysqli_stmt_execute($orderQuery);

$orders = mysqli_stmt_get_result($orderQuery);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Seller Orders</title>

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

        <a class="navbar-brand" href="seller.php">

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

                <!-- SELLER ORDERS -->

                <li class="nav-item">

                    <a class="nav-link active" href="seller_orders.php">
                        Orders
                    </a>

                </li>

                <!-- SELLER PROFILE -->

                <li class="nav-item">

                    <a class="nav-link" href="seller.php">
                        Profile
                    </a>

                </li>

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


<!-- SELLER ORDERS -->

<div class="container my-5">

    <h2 class="fw-bold mb-4">Customer Orders</h2>

    <?php if (mysqli_num_rows($orders) > 0) { ?>

        <?php while ($order = mysqli_fetch_assoc($orders)) { ?>

            <?php

            $order_id = (int) $order['order_id'];

            // GET ONLY THIS SELLER'S PRODUCTS
            $itemStmt = mysqli_prepare($conn, "

                SELECT
                    products.product_name,
                    order_items.quantity,
                    order_items.price,
                    (order_items.quantity * order_items.price) AS subtotal

                FROM order_items

                INNER JOIN products
                ON order_items.product_id = products.product_id

                WHERE order_items.order_id = ?
                AND products.seller_id = ?

            ");

            mysqli_stmt_bind_param(
                $itemStmt,
                "ii",
                $order_id,
                $seller_id
            );

            mysqli_stmt_execute($itemStmt);

            $itemQuery = mysqli_stmt_get_result($itemStmt);

            $seller_total = 0;

            // STATUS BADGE COLOR
            $status = $order['status'];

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

            <div class="card order-card shadow-sm mb-4">

                <div class="card-body p-4">

                    <!-- ORDER HEADER -->

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                        <h4 class="fw-bold mb-0">

                            Order #<?= $order_id; ?>

                        </h4>

                        <span class="badge bg-<?= $badge; ?>">

                            <?= htmlspecialchars($status); ?>

                        </span>

                    </div>

                    <p class="text-muted mt-2 mb-1">

                        Buyer:
                        <?= htmlspecialchars($order['buyer_name']); ?>

                    </p>

                    <p class="text-muted">

                        Date:
                        <?= htmlspecialchars($order['created_at']); ?>

                    </p>

                    <hr>

                    <!-- SELLER'S PRODUCTS -->

                    <h5 class="mb-3">Products Ordered</h5>

                    <?php while ($item = mysqli_fetch_assoc($itemQuery)) { ?>

                        <?php
                        $seller_total += (float) $item['subtotal'];
                        ?>

                        <div class="product-item border rounded p-3 mb-3">

                            <strong>

                                <?= htmlspecialchars($item['product_name']); ?>

                            </strong>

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

                    <!-- SELLER TOTAL -->

                    <h5 class="mt-3">

                        Total for Your Store:

                        <span class="text-success fw-bold">

                            ₱<?= number_format($seller_total, 2); ?>

                        </span>

                    </h5>

                    <hr>

                    <!-- UPDATE STATUS FORM -->

                    <h5 class="fw-bold mb-3">Update Order Status</h5>

                    <form method="POST">

                        <input
                            type="hidden"
                            name="order_id"
                            value="<?= $order_id; ?>">

                        <label class="form-label">
                            Order Status
                        </label>

                        <select
                            name="status"
                            class="form-select mb-3"
                            required>

                            <?php

                            $statuses = [
                                'Pending',
                                'Preparing',
                                'Packed',
                                'Out for Delivery',
                                'Delivered',
                                'Cancelled'
                            ];

                            foreach ($statuses as $option) {

                                $selected = ($status == $option)
                                    ? 'selected'
                                    : '';

                                echo '<option value="' .
                                    htmlspecialchars($option) .
                                    '" ' . $selected . '>' .
                                    htmlspecialchars($option) .
                                    '</option>';
                            }

                            ?>

                        </select>

                        <label class="form-label">
                            Status Description
                        </label>

                        <textarea
                            name="description"
                            class="form-control mb-3"
                            rows="3"
                            placeholder="Enter an update for the buyer..."><?= htmlspecialchars($order['status_description'] ?? ''); ?></textarea>

                        <button
                            type="submit"
                            name="updateStatus"
                            class="btn btn-success">

                            Update Status

                        </button>

                    </form>

                </div>

            </div>

        <?php } ?>

    <?php } else { ?>

        <div class="alert alert-info">

            No customer orders yet.

        </div>

    <?php } ?>

</div>


<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js">
</script>

</body>
</html>
