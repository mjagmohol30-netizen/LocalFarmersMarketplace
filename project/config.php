
<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "users_db";

try {
    $conn = new PDO(
        "mysql:host=$host;dbname=$database;charset=utf8mb4",$user, $password);

    // Set PDO error mode to exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}

?>
