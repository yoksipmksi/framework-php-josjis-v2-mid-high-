<?php
// pages/logout.php
// Logout cuma menerima POST (dari form di header.php) supaya tidak bisa
// dipicu lewat link/gambar sembarangan (CSRF logout).

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_verify($_POST['csrf_token'] ?? '')) {
    $_SESSION = [];
    session_destroy();
}

header('Location: /login');
exit;
