<?php

session_start();

// Periksa apakah pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    header('Location: /login.php');
    exit;
}

// Periksa apakah pengguna memiliki role admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    die('Akses ditolak. Kamu tidak memiliki izin.');
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - BOZET STORE</title>
</head>

<body>

    <h1>Dashboard Admin</h1>

    <p>
        Halo, <?= htmlspecialchars($_SESSION['name'], ENT_QUOTES, 'UTF-8') ?>!
    </p>

    <p>Selamat datang di halaman administrator BOZET STORE.</p>

    <form method="POST" action="/logout.php">
        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

        <button type="submit">Logout</button>
    </form>

</body>

</html>