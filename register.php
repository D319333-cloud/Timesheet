<?php session_start(); ?>

<!doctype html>
<html lang="nl">

<head>
    <title>Registreren</title>
    <?php require_once 'head.php'; ?>
</head>

<body>

<?php require_once 'header.php'; ?>

<div class="container">

    <h1>Registreren</h1>

    <form action="backend/registerController.php" method="POST">

        <div class="form-group">
            <label for="email">Email / Username:</label>
            <input type="text" name="email" id="email">
        </div>

        <div class="form-group">
            <label for="password">Wachtwoord:</label>
            <input type="password" name="password" id="password">
        </div>

        <div class="form-group">
            <label for="password_check">Herhaal wachtwoord:</label>
            <input type="password" name="password_check" id="password_check">
        </div>

        <input type="submit" value="Account aanmaken">

    </form>

</div>

</body>
</html>