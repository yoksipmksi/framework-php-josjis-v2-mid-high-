<?php
// pages/auth/login.php

// 1. Jalankan prosesnya terlebih dahulu
require __DIR__ . '/login_act.php';

// 2. Jika tidak ada redirect (berarti form belum disubmit atau ada error), render tampilannya
require __DIR__ . '/login_view.php';