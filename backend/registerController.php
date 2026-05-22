<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

if($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../register.php");
    exit;
}

require_once 'conn.php';

$email = $_POST['email'];
$password = $_POST['password'];
$password_check = $_POST['password_check'];

if(empty($email) || empty($password) || empty($password_check)) {
    die("Vul alle velden in!");
}

if($password !== $password_check) {
    die("Wachtwoorden komen niet overeen!");
}

$hash = password_hash($password, PASSWORD_DEFAULT);

$query = "INSERT INTO users (name, username, password, manager)
          VALUES (:name, :username, :password, 0)";

$statement = $conn->prepare($query);

$statement->execute([
    ":name" => $email,     
    ":username" => $email,
    ":password" => $hash
]);

header("Location: ../login.php");
exit;