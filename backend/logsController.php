<?php
session_start();

// beveiliging
if(!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

require_once 'conn.php';

$action = $_POST['action'] ?? '';

if($action === "create") {

    $date = $_POST['date'];
    $duration = $_POST['duration'];
    $department = $_POST['department'];
    $user = $_SESSION['user_id'];

    $query = "INSERT INTO logs (user, date, duration, department)
              VALUES (:user, :date, :duration, :department)";

    $statement = $conn->prepare($query);

    $statement->execute([
        ":user" => $user,
        ":date" => $date,
        ":duration" => $duration,
        ":department" => $department
    ]);

    header("Location: ../logs/index.php");
    exit;
}

if($action === "update") {

    $id = $_POST['id'];
    $duration = $_POST['duration'];

    $query = "UPDATE logs SET duration = :duration WHERE id = :id";

    $statement = $conn->prepare($query);

    $statement->execute([
        ":duration" => $duration,
        ":id" => $id
    ]);

    header("Location: ../logs/index.php");
    exit;
}

if($action === "delete") {

    $id = $_POST['id'];

    $query = "DELETE FROM logs WHERE id = :id";

    $statement = $conn->prepare($query);

    $statement->execute([":id" => $id]);

    header("Location: ../logs/index.php");
    exit;
}