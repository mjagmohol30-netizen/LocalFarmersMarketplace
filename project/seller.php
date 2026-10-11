<?php
session_start();
require_once "config.php";

if (!isset($_SESSION['email'])) {
  header("Location: index.php");
  exit();
}

if (($_SESSION['role'] ?? '') !== 'seller') {
  header("Location: buyer.php");
  exit();
}

function e($value)
{
  return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$email = $_SESSION['email'];
$stmt = mysqli_prepare($conn, "SELECT id, name, description FROM users WHERE email = ? AND role = 'seller'");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$user) {
  header("Location: index.php");
  exit();
}

$seller_id = (int) $user['id'];
$_SESSION['name'] = $user['name'];
$_SESSION['description'] = $user['description'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['saveDescription'])) {
  $description = trim($_POST['description'] ?? '');
  $stmt = mysqli_prepare($conn, "UPDATE users SET description = ? WHERE id = ?");
  mysqli_stmt_bind_param($stmt, "si", $description, $seller_id);
  mysqli_stmt_execute($stmt);
  mysqli_stmt_close($stmt);
  $_SESSION['description'] = $description;
  header("Location: seller.php");
  exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['updateProduct'])) {
  $id = (int) ($_POST['product_id'] ?? 0);
  $name = trim($_POST['product_name'] ?? '');
  $description = trim($_POST['description'] ?? '');
  $price = filter_var($_POST['price'] ?? '', FILTER_VALIDATE_FLOAT);
  $image = trim($_POST['image'] ?? '');

  if ($id <= 0 || $name === '' || $price === false || $price < 0) {
    $error = "Please enter a valid product name and price.";
  } else {
    $upload = $_FILES['upload_image'] ?? null;
    if ($upload && $upload['error'] !== UPLOAD_ERR_NO_FILE) {
      if ($upload['error'] !== UPLOAD_ERR_OK || $upload['size'] > 5 * 1024 * 1024) {
        $error = "Image upload failed or exceeds 5 MB.";
      } else {
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($upload['tmp_name']);
        $extensions = [
          'image/jpeg' => 'jpg',
          'image/png' => 'png',
          'image/gif' => 'gif',
          'image/webp' => 'webp'
        ];
        if (!isset($extensions[$mime])) {
          $error = "Please upload a JPG, PNG, GIF, or WebP image.";
        } else {
          if (!is_dir('uploads')) {
            mkdir('uploads', 0755, true);
          }
          $target = 'uploads/' . bin2hex(random_bytes(12)) . '.' . $extensions[$mime];
          if (move_uploaded_file($upload['tmp_name'], $target)) {
            $image = $target;
          } else {
            $error = "Unable to save the uploaded image.";
          }
        }
      }
    }

    if (!isset($error)) {
      $stmt = mysqli_prepare($conn, "UPDATE products SET product_name = ?, description = ?, price = ?, image = ? WHERE product_id = ? AND seller_id = ? AND status = 'available'");
      mysqli_stmt_bind_param($stmt, "ssdsii", $name, $description, $price, $image, $id, $seller_id);
      mysqli_stmt_execute($stmt);
      mysqli_stmt_close($stmt);
      header("Location: seller.php");
      exit();
    }
  }
}

$stmt = mysqli_prepare($conn, "SELECT * FROM products WHERE seller_id = ? AND status = 'available' ORDER BY created_at DESC, product_id DESC");
mysqli_stmt_bind_param($stmt, "i", $seller_id);
mysqli_stmt_execute($stmt);
$productQuery = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Seller Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" defer></script>
</head>

<body class="bg-light">

  <!--navbar-->
  <?php

  // Make sure session is started
  if (session_status() == PHP_SESSION_NONE) {
    session_start();
  }


  // Decide profile page
  if (isset($_SESSION['role']) && $_SESSION['role'] == "buyer") {

    $profilePage = "buyer.php";

  } else {

    $profilePage = "seller.php";

  }

  ?>


  <nav class="navbar navbar-expand-lg bg-dark navbar-dark">

    <div class="container-fluid">


      <!-- LOGO -->

      <a class="navbar-brand" href="<?= $profilePage ?>">

        <img src="logo.png" alt="Logo" style="width:40px;" class="rounded-pill">
        <strong>Local Farmers Marketplace</strong>
      </a>



      <!-- HAMBURGER -->

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">

        <span class="navbar-toggler-icon"></span>

      </button>




      <div class="collapse navbar-collapse" id="navbarMenu">


        <ul class="navbar-nav ms-auto">



          <?php if ($_SESSION['role'] == "buyer") { ?>



            <!-- BUYER CART -->

            <li class="nav-item dropdown">


              <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">


                <img src="cart.png" style="width:40px;" class="rounded-pill">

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
              <img src="logout.png" style="width:40px;" class="rounded-pill">
            </a>
          </li>
        </ul>
      </div>
    </div>
  </nav>
  <!---->

  <!-- Seller profile and description -->
  <section class="bg-secondary py-4">
    <div class="container">
      <div class="row g-3 align-items-stretch">
        <div class="col-md-auto">
          <div class="card h-100" style="width: 200px; max-width: 100%;">
            <img src="profilepic.png" class="card-img-top" alt="Profile picture">
            <div class="card-body">
              <h5>Welcome, <?= e($user['name']) ?>
                <a href="name_change.php"><img src="pen.png" alt="Change name" width="25"></a>
              </h5>
              <p class="card-text">Store name: <?= e($user['name']) ?></p>
            </div>
          </div>
        </div>
        <div class="col-md">
          <div class="card h-100">
            <div class="card-body">
              <h5>Store Description</h5>
              <?php if (isset($_GET['edit'])): ?>
                <form method="POST">
                  <textarea class="form-control mb-3" name="description"
                    rows="4"><?= e($_SESSION['description']) ?></textarea>
                  <button class="btn btn-success" name="saveDescription" type="submit">Save</button>
                  <a href="seller.php" class="btn btn-secondary">Cancel</a>
                </form>
              <?php else: ?>
                <p><?= nl2br(e($_SESSION['description'])) ?></p>
                <a href="seller.php?edit=1">
                  <img src="pen.png" alt="Edit description" width="30">
                </a>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Seller products -->
  <main class="container my-5">
    <h2 class="mb-4">My Products</h2>
    <?php if (isset($error)): ?>
      <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>

    <?php if (mysqli_num_rows($productQuery) === 0): ?>
      <div class="alert alert-secondary">No products added yet.</div>
    <?php endif; ?>

    <?php while ($row = mysqli_fetch_assoc($productQuery)): ?>
      <div class="card mb-3 shadow-sm" style="max-width: 900px;">
        <div class="row g-0">
          <div class="col-md-4">
            <img src="<?= e($row['image'] ?: 'https://placehold.co/400x300?text=No+Image') ?>"
              alt="<?= e($row['product_name']) ?>" class="img-fluid rounded-start"
              style="height: 250px; width: 100%; object-fit: cover;">
          </div>
          <div class="col-md-8">
            <div class="card-body">
              <?php if (isset($_GET['editProduct']) && (int) $_GET['editProduct'] === (int) $row['product_id']): ?>
                <h5>Edit Product</h5>
                <form method="POST" enctype="multipart/form-data">
                  <input type="hidden" name="product_id" value="<?= (int) $row['product_id'] ?>">
                  <label class="form-label" for="name<?= (int) $row['product_id'] ?>">Product Name</label>
                  <input id="name<?= (int) $row['product_id'] ?>" type="text" name="product_name" class="form-control mb-2"
                    value="<?= e($row['product_name']) ?>" required>
                  <label class="form-label">Description</label>
                  <textarea name="description" class="form-control mb-2" rows="3"><?= e($row['description']) ?></textarea>
                  <label class="form-label">Price</label>
                  <input type="number" name="price" class="form-control mb-2" min="0" step="0.01"
                    value="<?= e($row['price']) ?>" required>
                  <label class="form-label">Image URL or existing image path</label>
                  <input type="text" name="image" class="form-control mb-2" value="<?= e($row['image']) ?>">
                  <p class="my-2">OR</p>
                  <label class="form-label">Upload Image</label>
                  <input type="file" name="upload_image" class="form-control mb-3"
                    accept="image/jpeg,image/png,image/gif,image/webp">
                  <button type="submit" name="updateProduct" class="btn btn-success">Save Changes</button>
                  <a href="seller.php" class="btn btn-secondary">Cancel</a>
                </form>
              <?php else: ?>
                <h3 class="card-title"><?= e($row['product_name']) ?></h3>
                <p class="card-text"><?= nl2br(e($row['description'])) ?></p>
                <h5 class="text-success">₱<?= number_format((float) $row['price'], 2) ?></h5>
                <a href="seller.php?editProduct=<?= (int) $row['product_id'] ?>" class="btn btn-primary">Edit</a>
                <a href="delete_product.php?id=<?= (int) $row['product_id'] ?>" class="btn btn-danger"
                  onclick="return confirm('Are you sure you want to delete this product?');">Delete</a>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    <?php endwhile; ?>

    <div class="card border-secondary text-center p-5" style="max-width: 900px;">
      <a href="products.php" class="text-decoration-none">
        <div class="display-1 text-success">+</div>
        <h5 class="text-dark">Add New Product</h5>
      </a>
    </div>
  </main>
</body>

</html>