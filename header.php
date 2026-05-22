<?php require_once 'backend/config.php'; ?>

<header>
    <div class="container">

        <nav>
            <a href="/index.php">Home</a> |
            <a href="/logs/index.php">Logs</a>
        </nav>

        <div>
            <?php if (isset($_SESSION['user_id'])): ?>

                <p>Hallo <?php echo htmlspecialchars($_SESSION['username']); ?></p>

                <a href="/logout.php">
                    Uitloggen
                </a>

            <?php else: ?>

                <a href="/login.php">
                    Inloggen
                </a>

                <a href="/register.php">
                    Registreren
                </a>

            <?php endif; ?>
        </div>

    </div>
</header>