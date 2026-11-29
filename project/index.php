<?php
session_start();

$errors =[
'login' => $_SESSION['login_error'] ?? '',
'register' => $_SESSION['register_error'] ?? ''
];
$activeForm = $_SESSION['active_form'] ?? 'login';

session_unset();

function showError($error){
    return !empty($error) ? "<p class='error-message'>$error</p>" : '';
}

function isActiveForm($formName, $activeForm){
    return $formName === $activeForm ? 'active' : '';
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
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

<body class="farm-auth">

    <div class="container">
        <div class="form-box <?= isActiveForm('login', $activeForm); ?>" id="login-form">
            <form action="login_register.php" method="post">
                <h2>Login</h2>
                <?= showError($errors['login']); ?>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name="login"> Login</button>
                <p>Don't have an account? <a href="#" onclick="showForm('register-form')">Register</a></p>
            </form>
        </div>

            <div class="form-box  <?= isActiveForm('register', $activeForm); ?>" id="register-form">
            <form action="login_register.php" method="post">
                <h2>Register</h2>
                <?= showError($errors['register']); ?>
                <input type="text" name="name" placeholder="Name" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <select name="role">
<option value="">--Select Role--</option>
<option value="buyer">Buyer</option>
<option value="seller">Seller</option>
<option value="rider">Rider</option>
                </select>
                <button type="submit" name="register"> Register</button>
                <p>Already have an account? <a href="#" onclick="showForm('login-form')">Login</a></p>
            </form>
        </div>

    </div>

<script src="script.js"></script>
</body>

</html>