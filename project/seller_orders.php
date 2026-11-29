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

$stmt = $conn->prepare("
    SELECT id
    FROM users
    WHERE email = ? AND role = 'seller'
");

$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);


if (!$user) {
    header("Location: index.php");
    exit();
}

$seller_id = (int) $user['id'];

// STATUS UPDATE FEEDBACK
$sellerMessage = $_SESSION['seller_order_message'] ?? '';
unset($_SESSION['seller_order_message']);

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

   try {
    $conn->beginTransaction();

    // LOCK ORDER
    $lockStmt = $conn->prepare("
        SELECT status
        FROM orders
        WHERE order_id = ?
        FOR UPDATE
    ");

    $lockStmt->execute([$order_id]);
    $checkout = $lockStmt->fetch(PDO::FETCH_ASSOC);

    if (!$checkout || $checkout['status'] === 'Cancelled') {
        throw new DomainException(
            'This order is cancelled or unavailable. Its status cannot be changed.'
        );
    }

    // UPDATE SELLER ORDER STATUS
    $stmt = $conn->prepare("
        UPDATE seller_order_status
        SET status = ?, status_description = ?
        WHERE order_id = ? AND seller_id = ?
    ");

    $stmt->execute([
        $status,
        $description,
        $order_id,
        $seller_id
    ]);

    $conn->commit();

} catch (Throwable $error) {

    if ($conn->inTransaction()) {
        $conn->rollBack();
    }

    $_SESSION['seller_order_message'] =
        $error instanceof DomainException
            ? $error->getMessage()
            : 'Unable to update this order. Please try again.';
}

    header("Location: seller_orders.php");
    exit();
}

// GET ORDERS CONTAINING THIS SELLER'S PRODUCTS
$orderQuery = $conn->prepare("

    SELECT
        orders.order_id,
        orders.created_at,
        orders.status AS checkout_status,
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

$orderQuery->execute([$seller_id]);

$orders = $orderQuery->fetchAll(PDO::FETCH_ASSOC);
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

<!-- Agriculture UI styling -->
<style>
/* Agriculture theme: colors and typography */
:root{--farm-green:#285c38;--farm-dark:#193d28;--farm-leaf:#ecf3e5;--farm-cream:#f8f6ee;--farm-gold:#c5a55c;--bs-success:#285c38;--bs-success-rgb:40,92,56;--bs-primary:#285c38;--bs-primary-rgb:40,92,56;--bs-body-color:#283d2d;--bs-border-color:#dce5d5;}
body{background:radial-gradient(ellipse at top right,#e9efdc 0,transparent 55%),var(--farm-cream)!important;color:#283d2d;font-family:system-ui,-apple-system,"Segoe UI",sans-serif;line-height:1.65;min-height:100vh;}
h1,h2,h3,h4,h5,h6{color:var(--farm-dark);font-weight:700;line-height:1.25;letter-spacing:-.025em;}
h1,h2{font-family:Georgia,"Times New Roman",serif;}h2{margin-bottom:1.4rem;}
a{color:var(--farm-green);}a:hover{color:var(--farm-dark);}
.text-success,.product-price,.price,.section-title{color:var(--farm-green)!important;}.text-muted,.text-secondary{color:#667461!important;}
/* Navigation */
.navbar.bg-dark{background:var(--farm-dark)!important;border-bottom:3px solid var(--farm-gold);padding:1rem 0;box-shadow:0 4px 20px #193d2812;}
.navbar>.container-fluid{max-width:1240px;padding-inline:24px;}.navbar-brand{font-weight:700;letter-spacing:.02em;}.navbar-brand img{border-radius:12px;}
.navbar .nav-link{color:#edf3e7;padding:.6rem .85rem!important;border-radius:9px;}.navbar .nav-link:hover,.navbar .nav-link.active{background:#ffffff15;color:#fff;}.navbar-toggler{border-color:#ffffff60;}
.dropdown-menu{border:1px solid #dce5d5;border-radius:14px;padding:.5rem;box-shadow:0 12px 32px #193d281a;}.dropdown-item{border-radius:8px;padding:.6rem .8rem;}.dropdown-item:hover,.dropdown-item:focus{background:var(--farm-leaf);color:var(--farm-dark);}
/* Cards and product layouts */
.card,.order-card,.info-card,.feature-card,.product-slide,.total-box{border:1px solid #dce5d5!important;border-radius:20px!important;background:#fffefb;box-shadow:0 6px 24px #193d280a!important;overflow:hidden;}
.card-body{padding:1.6rem;}.card-title{margin-bottom:.8rem;}.card-text{color:#63705d;}.card img.img-fluid,.card .product-img{height:100%;min-height:250px;object-fit:cover;}.card .rounded-start,.product-img{border-radius:0!important;}
.product-item{background:#f5f8ef!important;border-color:#e0e8d7!important;border-radius:12px!important;}.product-price,.price{font-weight:750;font-size:1.5rem;}.product-info{padding:2rem;}.product-slide{min-height:0;}.product-image{height:380px;object-fit:cover;}.carousel-container{max-width:1000px;margin:36px auto;}.carousel-control-prev-icon,.carousel-control-next-icon{background-color:var(--farm-dark);box-shadow:0 3px 12px #0002;}.carousel-indicators button{background-color:var(--farm-green)!important;}.carousel-indicators{margin-bottom:.7rem;}.total-box{border-top:4px solid var(--farm-gold)!important;padding:2rem;}.order-card{border-left:4px solid var(--farm-green)!important;}
/* Buttons and inputs */
.btn{border-radius:10px;padding:.65rem 1.1rem;font-weight:600;transition:background-color .18s,box-shadow .18s;}.btn-success,.btn-primary{--bs-btn-bg:#285c38;--bs-btn-border-color:#285c38;--bs-btn-hover-bg:#193d28;--bs-btn-hover-border-color:#193d28;--bs-btn-active-bg:#193d28;--bs-btn-active-border-color:#193d28;--bs-btn-disabled-bg:#285c38;--bs-btn-disabled-border-color:#285c38;--bs-btn-focus-shadow-rgb:40,92,56;}.btn-secondary{--bs-btn-bg:#68715b;--bs-btn-border-color:#68715b;--bs-btn-hover-bg:#505945;--bs-btn-hover-border-color:#505945;}.btn-danger{--bs-btn-bg:#ab493c;--bs-btn-border-color:#ab493c;--bs-btn-hover-bg:#913d32;--bs-btn-hover-border-color:#913d32;}
.form-control,.form-select{background-color:#fffefb;border:1px solid #ccd8c3;border-radius:10px;padding:.75rem .9rem;color:#283d2d;}.form-control:focus,.form-select:focus{border-color:#719568;box-shadow:0 0 0 .22rem #285c3818;background-color:#fff;}.form-label,label{font-weight:600;color:#3d5237;}textarea.form-control{min-height:110px;}.badge{border-radius:7px;padding:.5rem .75rem;font-weight:600;}.alert{border-radius:12px;}.alert-info,.alert-secondary{background:#edf3e5;border-color:#dce5cf;color:#3d5533;}
/* Store profile and information pages */
section.bg-secondary{background:linear-gradient(120deg,#e3ecd7,#f1edda)!important;padding-block:2.5rem!important;border-bottom:1px solid #d4dfc7;}.card-img-top[src="profilepic.png"]{max-height:180px;object-fit:contain;background:var(--farm-leaf);padding:1.4rem;}.border-secondary.text-center.p-5{border:2px dashed #a1b68b!important;background:#f1f6e9;}.hero{background:radial-gradient(ellipse at top right,#547342 0,transparent 60%),var(--farm-dark);padding:90px 24px;border-bottom:5px solid var(--farm-gold);}.hero h1{color:#fffbea;}.hero .lead{color:#e2e9d6;}.bg-white{background:#fffefb!important;}.list-group-item{background:transparent;border-color:#e3e9db;}footer,footer.bg-dark{background:var(--farm-dark)!important;color:#f6f3e5;border-top:3px solid var(--farm-gold);}.page-title{margin-bottom:2rem;}
/* Add product page */
body.farm-products>.container.mt-5{max-width:760px;background:#fffefb;border:1px solid #dce5d5;border-top:5px solid var(--farm-green);padding:2.5rem;border-radius:20px;margin-bottom:3rem;box-shadow:0 8px 30px #193d280a;}
/* Login, registration and change name */
body.farm-auth{padding:32px 16px;background:radial-gradient(ellipse at 10% 20%,#56763e77,transparent 55%),linear-gradient(135deg,#193d28,#315934 55%,#768454)!important;}.farm-auth .container{max-width:460px;width:100%;padding:0;margin:0 auto;}.form-box{max-width:460px;padding:38px;background:#fffefb;border:1px solid #dce5d5;border-top:5px solid var(--farm-gold);border-radius:22px;box-shadow:0 20px 60px #102d2740;}.form-box h2{font-size:2.2rem;color:var(--farm-dark);}.form-box input,.form-box select,.farm-name input{background:#f7f9f2;border:1px solid #d2ddc8;border-radius:10px;padding:13px 15px;}.form-box input:focus,.form-box select:focus{border-color:#719568;box-shadow:0 0 0 3px #285c3818;}.form-box button,.farm-name button{background:var(--farm-green);border-radius:10px;font-weight:600;}.form-box button:hover,.farm-name button:hover{background:var(--farm-dark);}.form-box p a{color:var(--farm-green);font-weight:600;}.farm-name form{background:#fffefb;border:1px solid #dce5d5;border-top:5px solid var(--farm-gold);border-radius:22px;box-shadow:0 16px 50px #193d2820;}.farm-name .close-btn{color:#68715b;}
/* Responsive spacing */
@media(max-width:767px){.navbar>.container-fluid{padding-inline:16px;}.navbar-nav{padding-top:12px;}.card-body,.product-info{padding:1.25rem;}.product-image{height:260px;}.card img.img-fluid,.card .product-img{height:240px;min-height:0;width:100%;}.hero{padding:60px 20px;}.form-box{padding:28px 22px;}.farm-products>.container.mt-5{width:calc(100% - 24px);padding:1.5rem;}h1{font-size:2.25rem;}.total-box{padding:1.5rem;}}
@media(prefers-reduced-motion:reduce){*{transition:none!important;scroll-behavior:auto!important;}}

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

    <?php if ($sellerMessage !== '') { ?>
        <div class="alert alert-warning" role="alert">
            <?= htmlspecialchars($sellerMessage); ?>
        </div>
    <?php } ?>

  <?php if (count($orders) > 0) { ?>

    <?php foreach ($orders as $order) { ?>

            <?php

            $order_id = (int) $order['order_id'];

            // GET ONLY THIS SELLER'S PRODUCTS
            $itemStmt = $conn->prepare("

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

$itemStmt->execute([
    $order_id,
    $seller_id
]);

$itemQuery = $itemStmt->fetchAll(PDO::FETCH_ASSOC);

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

                    <?php foreach ($itemQuery as $item) { ?>
                    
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

                    <?php if ($order['checkout_status'] === 'Cancelled') { ?>
                        <div class="alert alert-danger mb-0">
                            This order has been cancelled. Its status cannot be changed.
                        </div>
                    <?php } else { ?>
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
                    <?php } ?>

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
