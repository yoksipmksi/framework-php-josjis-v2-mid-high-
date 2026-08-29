<?php
// pages/admin/edit.php
require_once BASE_PATH . '/core/database.php';
require_admin();

$id = (int)($_GET['id'] ?? 0);
$user = User::find($id);

if (!$user) {
    http_response_code(404);
    $page_title = "Pengguna Tidak Ditemukan";
    require BASE_PATH . '/components/header.php';
    echo '<div class="bg-white p-8 rounded-xl shadow-sm border border-slate-200 text-center max-w-lg mx-auto mt-10">';
    echo '<h1 class="text-2xl font-bold text-slate-900 mb-2">404</h1>';
    echo '<p class="text-slate-500">Pengguna tidak ditemukan.</p>';
    echo '<a href="/admin" class="inline-block mt-4 text-indigo-600 hover:text-indigo-700">&larr; Kembali</a>';
    echo '</div>';
    require BASE_PATH . '/components/footer.php';
    exit;
}

require __DIR__ . '/edit_act.php';
require __DIR__ . '/edit_view.php';
