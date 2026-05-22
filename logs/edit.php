<?php
session_start();

if(!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

require_once '../backend/conn.php';

$id = $_GET['id'];

$query = "SELECT * FROM logs WHERE id = :id";
$statement = $conn->prepare($query);
$statement->execute([":id" => $id]);
$log = $statement->fetch(PDO::FETCH_ASSOC);
?>

<!doctype html>
<html lang="nl">

<head>
    <title>Log bewerken</title>
    <?php require_once '../head.php'; ?>
</head>

<body>

<?php require_once '../header.php'; ?>

<div class="container">

    <h1>Log bewerken</h1>

    <div style="display: flex; gap: 20px; align-items: flex-start;">

        <form action="../backend/logsController.php" method="POST">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" value="<?php echo $log['id']; ?>">

            <p><strong>Datum:</strong> <?php echo $log['date']; ?></p>
            <p><strong>Afdeling:</strong> <?php echo ucfirst($log['department']); ?></p>

            <label for="duration">Duur (uren):</label>
            <input type="number" name="duration" id="duration" value="<?php echo $log['duration']; ?>">

            <br><br>
            <input type="submit" value="Opslaan">
        </form>

        <form action="../backend/logsController.php" method="POST">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="<?php echo $log['id']; ?>">
            <input type="submit" value="Verwijderen">
        </form>

    </div>

</div>

</body>
</html>