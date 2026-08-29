<?php
// pages/auth/login_act.php
// Satu halaman login untuk SEMUA role (admin & user biasa) — role yang
// membedakan tujuan redirect dan hak akses, bukan halaman loginnya.

require_once BASE_PATH . '/core/database.php';

// Kalau sudah login, tendang ke tujuan sesuai role, tidak perlu login lagi
if (isset($_SESSION['user_id'])) {
    header("Location: " . (($_SESSION['role'] ?? '') === 'admin' ? '/admin' : '/'));
    exit;
}

// Siapkan variabel untuk dikirim ke View
$error = null;
$email_lama = '';

// Proses hanya jika form di-submit (metode POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Cegah CSRF: token di form harus cocok dengan token di sesi
    if (!csrf_verify($_POST['csrf_token'] ?? '')) {
        $error = "Sesi form sudah tidak valid, silakan coba lagi.";
    } else {
        // Batasi percobaan login (proteksi brute-force sederhana, tanpa dependency)
        $_SESSION['login_attempts'] = $_SESSION['login_attempts'] ?? 0;
        $_SESSION['login_locked_until'] = $_SESSION['login_locked_until'] ?? 0;

        if (time() < $_SESSION['login_locked_until']) {
            $error = "Terlalu banyak percobaan. Coba lagi dalam beberapa saat.";
        } else {
            // Ambil data dari form
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            // Simpan email agar user tidak perlu mengetik ulang jika salah password
            $email_lama = $email;

            // Validasi kosong
            if (empty($email) || empty($password)) {
                $error = "Email dan password wajib diisi.";
            } else {
                // Cari user di database (role apa pun: admin atau user)
                $user = User::findByEmail($email);

                // Verifikasi password (asumsi di DB disimpan pakai password_hash)
                if ($user && password_verify($password, $user['password'])) {

                    // Berhasil! Reset penghitung percobaan
                    unset($_SESSION['login_attempts'], $_SESSION['login_locked_until']);

                    // Regenerasi ID sesi supaya sesi lama (sebelum login) tidak
                    // bisa dipakai untuk membajak sesi yang baru login (session fixation).
                    session_regenerate_id(true);

                    // Simpan sesi — role disimpan apa adanya dari DB, jadi
                    // halaman login ini otomatis fleksibel untuk semua role.
                    $_SESSION['user_id']   = $user['id'];
                    $_SESSION['user_name'] = $user['name'];
                    $_SESSION['role']      = $user['role'] ?? 'user';

                    // Arahkan sesuai role: admin -> panel admin, lainnya -> beranda
                    header("Location: " . ($_SESSION['role'] === 'admin' ? '/admin' : '/'));
                    exit;

                } else {
                    $_SESSION['login_attempts']++;
                    // Setelah 5 kali gagal, kunci selama 60 detik
                    if ($_SESSION['login_attempts'] >= 5) {
                        $_SESSION['login_locked_until'] = time() + 60;
                        $_SESSION['login_attempts'] = 0;
                    }
                    $error = "Email atau password salah.";
                }
            }
        }
    }
}
