<?php
// pages/admin/delete.php
require_once BASE_PATH . '/core/database.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_verify($_POST['csrf_token'] ?? '')) {
    http_response_code(400);
    exit('Permintaan tidak valid.');
}

$id = (int)($_POST['id'] ?? 0);

if ($id === (int)$_SESSION['user_id']) {
    flash_set('Tidak bisa menghapus akun sendiri.', 'error');
    header('Location: /admin');
    exit;
}

$target = User::find($id);

if ($target) {
    if ($target['role'] === 'admin' && User::countByRole('admin') <= 1) {
        flash_set('Tidak bisa menghapus admin terakhir.', 'error');
        header('Location: /admin');
        exit;
    }

    User::delete($id);
    flash_set('Pengguna berhasil dihapus.');
} else {
    flash_set('Pengguna tidak ditemukan.', 'error');
}

header('Location: /admin');
exit;
