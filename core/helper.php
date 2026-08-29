<?php
// core/helper.php
// Kumpulan fungsi bantuan global, dipanggil dari mana saja (page/view/action).

// ==========================================
// ENV LOADER
// ==========================================
// Parser .env sederhana, tanpa dependency composer.
// Format: KEY=VALUE, satu baris per variabel, baris yang diawali # diabaikan.
function load_env($path) {
    if (!is_readable($path)) {
        return;
    }
    foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || strpos($line, '#') === 0 || strpos($line, '=') === false) {
            continue;
        }
        [$key, $value] = explode('=', $line, 2);
        $key = trim($key);
        $value = trim($value, " \t\n\r\0\x0B\"'");
        if (getenv($key) === false) {
            putenv("$key=$value");
        }
    }
}

// Ambil variabel env, dengan nilai default kalau tidak ditemukan.
function env($key, $default = null) {
    $value = getenv($key);
    return $value === false ? $default : $value;
}

// ==========================================
// ESCAPING
// ==========================================
// Shorthand untuk htmlspecialchars() supaya view tidak berulang-ulang menulisnya.
function e($string) {
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

// ==========================================
// CSRF PROTECTION
// ==========================================
// Buat/ambil token CSRF untuk sesi berjalan.
function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Cetak hidden input siap pakai di dalam <form>.
function csrf_field() {
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

// Verifikasi token yang dikirim form dengan yang ada di sesi.
function csrf_verify($token) {
    return !empty($_SESSION['csrf_token']) && !empty($token)
        && hash_equals($_SESSION['csrf_token'], $token);
}

// ==========================================
// AUTENTIKASI & OTORISASI
// ==========================================
// Halaman login cuma satu untuk semua role; fungsi-fungsi ini yang
// membedakan akses berdasarkan role yang tersimpan di sesi.

function is_logged_in() {
    return !empty($_SESSION['user_id']);
}

function is_admin() {
    return is_logged_in() && ($_SESSION['role'] ?? '') === 'admin';
}

// Panggil di awal halaman yang wajib login. Kalau belum, lempar ke /login.
function require_login() {
    if (!is_logged_in()) {
        header('Location: /login');
        exit;
    }
}

// Panggil di awal halaman yang wajib admin (mis. semua halaman di pages/admin).
function require_admin() {
    require_login();
    if (!is_admin()) {
        http_response_code(403);
        $page_title = "Akses Ditolak";
        require BASE_PATH . '/components/header.php';
        echo '<div class="bg-white p-8 rounded-xl shadow-sm border border-slate-200 text-center max-w-lg mx-auto mt-10">';
        echo '<h1 class="text-2xl font-bold text-slate-900 mb-2">403 - Akses Ditolak</h1>';
        echo '<p class="text-slate-500">Halaman ini khusus untuk admin.</p>';
        echo '</div>';
        require BASE_PATH . '/components/footer.php';
        exit;
    }
}

// ==========================================
// FLASH MESSAGE
// ==========================================
// Pesan sekali-tampil setelah redirect, misal "Pengguna berhasil ditambahkan".

function flash_set($message, $type = 'success') {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

// Ambil sekaligus hapus pesan flash yang tersimpan (null kalau tidak ada).
function flash_get() {
    if (empty($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}
