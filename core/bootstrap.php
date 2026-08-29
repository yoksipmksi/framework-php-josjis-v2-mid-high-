<?php
// core/bootstrap.php
// Pusat "nyala"-nya aplikasi: load .env, atur mode debug/production,
// pasang error & exception handler, pasang security header. Dipanggil
// SEKALI di awal public/index.php, sebelum apa pun lain jalan.

require_once __DIR__ . '/helper.php';

define('BASE_PATH', dirname(__DIR__));
load_env(BASE_PATH . '/.env');

// ==========================================
// MODE DEBUG vs PRODUCTION
// ==========================================
// APP_DEBUG=true  -> error tampil detail di layar (buat development)
// APP_DEBUG=false -> error disamarkan dari user, tapi tetap dicatat ke log
//                    (WAJIB false di production, supaya path file / query
//                    SQL tidak bocor ke pengunjung)
define('APP_DEBUG', env('APP_DEBUG', 'false') === 'true');

if (APP_DEBUG) {
    ini_set('display_errors', 1);
} else {
    ini_set('display_errors', 0);
}
error_reporting(E_ALL);
ini_set('log_errors', 1);
ini_set('error_log', BASE_PATH . '/storage/logs/error.log');

// ==========================================
// EXCEPTION & ERROR HANDLER
// ==========================================
// Menangkap SEMUA exception yang tidak ditangkap manual (termasuk PDOException
// dari koneksi/query database yang gagal) supaya:
// 1. Selalu tercatat ke storage/logs/error.log dengan detail lengkap
// 2. User di production cuma lihat pesan generik, bukan detail internal
set_exception_handler(function (Throwable $e) {
    $message = sprintf(
        "[%s] %s in %s:%d\nStack trace:\n%s\n",
        date('Y-m-d H:i:s'),
        $e->getMessage(),
        $e->getFile(),
        $e->getLine(),
        $e->getTraceAsString()
    );
    error_log($message);

    http_response_code(500);
    if (APP_DEBUG) {
        echo '<pre style="padding:20px;background:#1e1e1e;color:#f87171;font-size:14px;white-space:pre-wrap;">';
        echo htmlspecialchars($message);
        echo '</pre>';
    } else {
        echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>500</title></head>';
        echo '<body style="font-family:sans-serif;text-align:center;padding:60px;color:#334155;">';
        echo '<h1>500 - Terjadi Kesalahan</h1><p>Silakan coba lagi nanti.</p>';
        echo '</body></html>';
    }
});

// Ubah warning/notice PHP biasa jadi Exception juga, supaya ikut tertangkap
// exception handler di atas dan tercatat rapi (bukan cuma nongol di tengah HTML).
set_error_handler(function ($severity, $message, $file, $line) {
    if (!(error_reporting() & $severity)) {
        return false;
    }
    throw new ErrorException($message, 0, $severity, $file, $line);
});

// ==========================================
// AUTOLOAD SEDERHANA
// ==========================================
// Supaya tidak perlu require_once manual tiap butuh Model/Validator/dst.
// Cari class-nya di core/<Nama>.php dulu, kalau tidak ada coba core/models/<Nama>.php.
// Ini bukan PSR-4 penuh, cuma cukup buat kebutuhan project ini.
spl_autoload_register(function ($class) {
    $candidates = [
        BASE_PATH . "/core/{$class}.php",
        BASE_PATH . "/core/models/{$class}.php",
    ];
    foreach ($candidates as $file) {
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// ==========================================
// SECURITY HEADERS
// ==========================================
// Murah dipasang, langsung nambah proteksi dasar di setiap response.
header('X-Frame-Options: SAMEORIGIN');           // cegah halaman ditaruh di <iframe> situs lain (clickjacking)
header('X-Content-Type-Options: nosniff');       // cegah browser "menebak" tipe file selain yang dikirim server
header('Referrer-Policy: strict-origin-when-cross-origin');
if (!APP_DEBUG) {
    // CSP ketat cukup aman dipasang karena project ini tidak load script/style dari CDN eksternal.
    // Kalau nanti nambah CDN, tambahkan domainnya di sini.
    header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; style-src 'self' 'unsafe-inline';");
}
