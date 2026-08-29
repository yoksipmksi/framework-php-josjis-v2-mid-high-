<?php
// core/Router.php

class Router {
    
    // 1. DAFTAR URL KUSTOM (Pengecualian)
    // Format: 'url-yang-diketik' => 'lokasi/file/asli'
    private static $custom_routes = [
        'login'           => 'auth/login',         // Akses /login -> eksekusi pages/auth/login.php
        'tentang-kami'    => 'about',              // Akses /tentang-kami -> eksekusi pages/about.php
    ];

    public static function run() {
        $request_uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $path = trim($request_uri, '/');

        if (empty($path)) {
            $path = 'index';
        }

        // ==========================================
        // FITUR BARU: PENGECEKAN URL KUSTOM (ALIAS)
        // ==========================================
        if (array_key_exists($path, self::$custom_routes)) {
            // Jika URL cocok dengan daftar kustom, ubah path ke file asli
            $path = self::$custom_routes[$path];
        }

        // ==========================================
        // FITUR BARU: URL DINAMIS (Contoh untuk SEO/Artikel)
        // ==========================================
        // Jika Anda ingin membuat URL seperti /artikel/judul-artikel-saya
        // yang mengarah ke file pages/artikel/read.php
        if (preg_match('#^artikel/([a-zA-Z0-9\-]+)$#', $path, $matches)) {
            $_GET['slug'] = $matches[1]; // Tangkap judulnya, masukkan ke $_GET
            $path = 'artikel/read';      // Arahkan ke file ini
        }

        // ==========================================
        // KEAMANAN: VALIDASI PATH (Cegah Path Traversal)
        // ==========================================
        // Hanya izinkan huruf, angka, garis miring, strip, dan underscore.
        // Ini mencegah URL seperti /../core/config dipakai untuk mengakses
        // file di luar folder /pages.
        if ($path !== '' && (strpos($path, '..') !== false || !preg_match('#^[a-zA-Z0-9/_-]+$#', $path))) {
            http_response_code(400);
            echo "<h1>400 - Permintaan Tidak Valid</h1>";
            return;
        }

        // 4. Susun lokasi file yang dicari
        $base_dir = BASE_PATH . '/pages/';

        $file_path = $base_dir . $path . '.php';
        $folder_index = $base_dir . $path . '/index.php';

        // Pastikan hasil akhirnya benar-benar masih di dalam /pages
        // (lapisan pertahanan kedua, jaga-jaga ada celah dari validasi di atas)
        $real_base = realpath($base_dir);
        if (file_exists($file_path) && strpos(realpath($file_path), $real_base) !== 0) {
            http_response_code(400);
            echo "<h1>400 - Permintaan Tidak Valid</h1>";
            return;
        }

        // 5. Eksekusi File
        if (file_exists($file_path)) {
            require $file_path;
        } elseif (file_exists($folder_index)) {
            require $folder_index;
        } else {
            http_response_code(404);
            echo "<h1>404 - Halaman Tidak Ditemukan</h1>";
            echo "<p>File untuk URL <b>/{$path}</b> tidak ada di folder /pages.</p>";
        }
    }
}