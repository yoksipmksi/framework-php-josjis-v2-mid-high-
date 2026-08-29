<?php
// public/index.php
session_start();

// bootstrap.php yang mendefinisikan BASE_PATH, load .env, atur mode
// debug/production, pasang error handler, dan security headers.
require_once __DIR__ . '/../core/bootstrap.php';

// Load Database
require_once BASE_PATH . '/core/database.php';

// Load Router
require_once BASE_PATH . '/core/router.php';
Router::run();
