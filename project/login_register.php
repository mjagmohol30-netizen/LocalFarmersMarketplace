<?php

session_start();
require_once 'config.php';


////////////////////
if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $checkEmail = $conn->query("SELECT email FROM users WHERE email = '$email'");
    if ($checkEmail->num_rows > 0) {
        $_SESSION['register_error'] = 'Email is already register';
        $_SESSION['active_form'] = 'register';
    } else {
        $conn->query("INSERT INTO users (name, email, password, role, description) VALUES ('$name', '$email', '$password', '$role', '')");
    }

    header("Location: index.php");
    exit();
}

////////////////////////////
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE email = '$email'");
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['description'] = $user['description'];

            if ($user['role'] === 'buyer') {
                header("Location: buyer.php");
            } else {
                header("Location: seller.php");
            }
            exit();
        }
    }

    $_SESSION['login_error'] = 'Incorrect email or password';
    $_SESSION['active_form'] = 'login';
    header("Location: index.php");
    exit();
}


/////////////////////////

if (isset($_POST['change_name'])) {

    $newName = $_POST['name'];
    $email = $_SESSION['email'];

    $conn->query("UPDATE users SET name='$newName' WHERE email='$email'");

    $_SESSION['name'] = $newName;

  header("Location: " . ($_SESSION['role'] == "buyer" ? "buyer.php" : "seller.php"));
exit();
}
////////////////////

if (isset($_POST['change_description'])) {

    $newDescription = $_POST['description'];
    $email = $_SESSION['email'];

    $conn->query("UPDATE users
                  SET description='$newDescription'
                  WHERE email='$email'");

    $_SESSION['description'] = $newDescription;

 header("Location: " . ($_SESSION['role'] == "buyer" ? "buyer.php" : "seller.php"));
exit();
}


?>