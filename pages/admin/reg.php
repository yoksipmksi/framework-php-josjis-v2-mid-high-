<?php
// pages/admin/reg.php
// Registrasi pengguna baru — HANYA bisa diakses admin (bukan halaman publik).

require_once BASE_PATH . '/core/database.php';
require_admin();

require __DIR__ . '/reg_act.php';
require __DIR__ . '/reg_view.php';
