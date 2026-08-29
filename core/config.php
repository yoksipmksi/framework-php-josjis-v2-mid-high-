<?php
// core/config.php

// Muat variabel dari file .env (kalau ada) supaya kredensial
// tidak ditulis langsung di source code / ikut ke git.
require_once __DIR__ . '/helper.php';
load_env(BASE_PATH . '/.env');

// Ambil nilai dari .env, dengan fallback default untuk dev lokal
// kalau file .env belum dibuat.
define('DB_HOST', env('DB_HOST', '127.0.0.1'));
define('DB_NAME', env('DB_NAME', 'framework-josjis'));
define('DB_USER', env('DB_USER', 'root'));
define('DB_PASS', env('DB_PASS', ''));
