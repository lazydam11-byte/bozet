<?php

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    die('Metode request tidak diizinkan.');
}

$submittedToken = $_POST['csrf_token'] ?? '';

if (
    !is_string($submittedToken) ||
    !isset($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $submittedToken)
) {
    http_response_code(403);
    die('Permintaan ditolak. Token keamanan tidak valid.');
}

// Hapus seluruh data session
$_SESSION = [];

// Hancurkan session
session_destroy();

// Redirect setelah logout
header('Location: login.php');
exit;
