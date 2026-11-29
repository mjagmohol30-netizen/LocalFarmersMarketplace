
<?php

session_start();
require_once 'config.php';

////////////////////////////
// REGISTER
////////////////////////////

if (isset($_POST['register'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    // Check if email already exists
    $checkEmail = $conn->prepare("SELECT email FROM users WHERE email = ?");
    $checkEmail->execute([$email]);

    $existingUser = $checkEmail->fetch();
    if ($existingUser ) {

        $_SESSION['register_error'] = 'Email is already registered';
        $_SESSION['active_form'] = 'register';

    } else {

        // Insert new user
        $stmt = $conn->prepare("
            INSERT INTO users (name, email, password, role, description)
            VALUES (?, ?, ?, ?, '')
        ");

        $stmt->execute([$name, $email, $password, $role]);

    }

    header("Location: index.php");
    exit();
}


////////////////////////////
// LOGIN
////////////////////////////

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    // Find user by email
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {

        $_SESSION['name'] = $user['name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['description'] = $user['description'];

        // Redirect based on user role
        switch ($user['role']) {

            case 'buyer':
                header("Location: buyer.php");
                break;

            case 'seller':
                header("Location: seller.php");
                break;

            case 'rider':
                header("Location: rider.php");
                break;

            default:
                $_SESSION['login_error'] = 'Invalid user role';
                $_SESSION['active_form'] = 'login';
                header("Location: index.php");
                exit();
        }

        exit();

    } else {

        $_SESSION['login_error'] = 'Incorrect email or password';
        $_SESSION['active_form'] = 'login';

        header("Location: index.php");
        exit();
    }
}


////////////////////////////
// CHANGE NAME
////////////////////////////

if (isset($_POST['change_name'])) {

    $newName = $_POST['name'];
    $email = $_SESSION['email'];

    $stmt = $conn->prepare("
        UPDATE users
        SET name = ?
        WHERE email = ?
    ");

    $stmt->execute([$newName, $email]);

    $_SESSION['name'] = $newName;

    header("Location: " . ($_SESSION['role'] == "buyer" ? "buyer.php" : ($_SESSION['role'] == "rider" ? "rider.php" : "seller.php")));

    exit();
}


////////////////////////////
// CHANGE DESCRIPTION
////////////////////////////

if (isset($_POST['change_description'])) {

    $newDescription = $_POST['description'];
    $email = $_SESSION['email'];

    $stmt = $conn->prepare("
        UPDATE users
        SET description = ?
        WHERE email = ?
    ");

    $stmt->execute([$newDescription, $email]);

    $_SESSION['description'] = $newDescription;

    header("Location: " . ($_SESSION['role'] == "buyer" ? "buyer.php" : ($_SESSION['role'] == "rider" ? "rider.php" : "seller.php")));

    exit();
}

?>
