<?php

session_start();

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BOZET STORE</title>
</head>

<body>

    <h1>BOZET STORE</h1>

    <?php if (isset($_SESSION['user_id'])): ?>

        <h2>
            Halo, <?= htmlspecialchars($_SESSION['name'], ENT_QUOTES, 'UTF-8') ?>!
        </h2>

        <form method="POST" action="logout.php">
            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

            <button type="submit">Logout</button>
        </form>

    <?php else: ?>

        <a href="login.php">Login</a>
        <a href="register.php">Register</a>

    <?php endif; ?>

</body>

</html>