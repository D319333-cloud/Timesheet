<?php 
session_start(); 
?>

<!doctype html>
<html lang="nl">

<head>
    <title>TimeSheet / Logs</title>
    <?php require_once '../head.php'; ?>
</head>

<body>

    <?php require_once '../header.php'; ?>

    <div class="container">

        <h1>TimeSheet / Logs</h1>
        <a href="create.php">Nieuwe log maken &gt;</a>

        <?php
        if(!isset($_SESSION['user_id']))
        {
            echo "<p>Je moet ingelogd zijn om je logs te bekijken.</p>";
            exit;
        }

        require_once '../backend/conn.php';

        if(isset($_GET['department']) && $_GET['department'] !== "")
        {
            $department = $_GET['department'];

            $query = "SELECT * FROM logs 
                      WHERE user = :user 
                      AND department = :department
                      ORDER BY date DESC";

            $statement = $conn->prepare($query);
            $statement->execute([
                ":user" => $_SESSION['user_id'],
                ":department" => $department
            ]);
        }
        else
        {
       
            $query = "SELECT * FROM logs WHERE user = :user ORDER BY date DESC";
            $statement = $conn->prepare($query);
            $statement->execute([":user" => $_SESSION['user_id']]);
        }

        $logs = $statement->fetchAll(PDO::FETCH_ASSOC);

     
        echo "<p>Aantal logs: " . count($logs) . "</p>";
        ?>

     
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
            <p>Filter op afdeling:</p>

            <form action="" method="GET">
                <select name="department" id="department">
                    <option value=""> Alles</option>
                    <option value="personeel">Personeel</option>
                    <option value="horeca">Horeca</option>
                    <option value="techniek">Techniek </option>
                    <option value="inkoop">Inkoop</option>
                    <option value="klantenservice">Klantenservice</option>
                    <option value="groen">Groen</option>
                    <option value="attracties">Attracties</option>
                </select>

                <input type="submit" value="filter">
            </form>
        </div>

        <table>
            <tr>
                <th>Duur</th>
                <th>Afdeling</th>
                <th>Datum &downarrow;</th>
                <th>Aanpassen</th>
            </tr>

            <?php foreach($logs as $log): ?>
                <tr>
                    <td><?php echo $log['duration'] . "u"; ?></td>
                    <td><?php echo ucfirst($log['department']); ?></td>
                    <td><?php echo $log['date']; ?></td>
                    <td><a href="edit.php?id=<?php echo $log['id']; ?>">aanpassen</a></td>
                </tr>
            <?php endforeach; ?>
        </table>

    </div>

</body>

</html>