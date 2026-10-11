
<?php
session_start();
if (isset($_SESSION['role']) && $_SESSION['role'] == 'buyer') {
    $profilePage = "buyer.php";
} else {
    $profilePage = "seller.php";
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Name</title>

    <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
    rel="stylesheet">

    <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js">
    </script>

    <style>
        * {
            padding: 0;
            margin: 0;
            box-sizing: border-box;
        }

        body {
            background-color: #f3f5f9;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: Arial, sans-serif;
        }

        form {
            background-color: white;
            padding: 40px;
            width: 100%;
            max-width: 420px;
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
        }

        input {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            outline: none;
            margin-bottom: 20px;
            transition: 0.3s;
        }

        input:focus {
            border-color: #198754;
            box-shadow: 0 0 0 3px rgba(25, 135, 84, 0.12);
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #198754;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background-color: #146c43;
        }

        @media (max-width: 480px) {
            form {
                margin: 20px;
                padding: 30px 25px;
            }
        }
        form {
    position: relative;
}

.close-btn {
    position: absolute;
    top: 12px;
    right: 15px;
    font-size: 26px;
    color: #777;
    text-decoration: none;
    line-height: 1;
    transition: 0.3s;
}

.close-btn:hover {
    color: #dc3545;
}
    </style>
</head>

<body>

    <form action="login_register.php" method="POST">

      <a href="<?= $profilePage ?>" class="close-btn" aria-label="Cancel">&times;</a>

    <input
        type="text"
        name="name"
        placeholder="New name"
    >

    <button name="change_name">
        Change Name
    </button>

    </form>

</body>
</html>
