<?php
// pages/admin/index.php
// Dashboard kelola pengguna — hanya admin.

require_once BASE_PATH . '/core/database.php';
require_admin();

$page_title = "Kelola Pengguna";

// Pagination sederhana lewat User::paginate() (base Model)
$page = (int)($_GET['page'] ?? 1);
$result = User::paginate($page, 10);
$users = $result['items'];

require BASE_PATH . '/components/header.php';
?>

<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Kelola Pengguna</h1>
    <a href="/admin/reg" class="bg-indigo-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-indigo-700 transition">
        + Tambah Pengguna
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
            <tr>
                <th class="px-6 py-3">Nama</th>
                <th class="px-6 py-3">Email</th>
                <th class="px-6 py-3">Role</th>
                <th class="px-6 py-3">Terdaftar</th>
                <th class="px-6 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
        <?php if (empty($users)): ?>
            <tr><td colspan="5" class="px-6 py-8 text-center text-slate-400">Belum ada pengguna.</td></tr>
        <?php endif; ?>
        <?php foreach ($users as $u): ?>
            <tr>
                <td class="px-6 py-4 font-medium text-slate-900"><?= e($u['name']) ?></td>
                <td class="px-6 py-4 text-slate-600"><?= e($u['email']) ?></td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 rounded-full text-xs font-medium <?= $u['role'] === 'admin' ? 'bg-indigo-50 text-indigo-600' : 'bg-slate-100 text-slate-600' ?>">
                        <?= e(ucfirst($u['role'])) ?>
                    </span>
                </td>
                <td class="px-6 py-4 text-slate-500"><?= e(date('d M Y', strtotime($u['created_at']))) ?></td>
                <td class="px-6 py-4 text-right">
                    <a href="/admin/edit?id=<?= (int)$u['id'] ?>" class="text-indigo-600 hover:text-indigo-700 font-medium mr-3">Edit</a>
                    <form method="POST" action="/admin/delete" class="inline" onsubmit="return confirm('Hapus pengguna ini?');">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                        <button type="submit" class="text-red-600 hover:text-red-700 font-medium">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php if ($result['last_page'] > 1): ?>
    <div class="flex justify-center gap-2 mt-6">
        <?php for ($p = 1; $p <= $result['last_page']; $p++): ?>
            <a href="/admin?page=<?= $p ?>"
               class="px-3 py-1.5 rounded-lg text-sm border <?= $p === $result['current_page'] ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' ?>">
                <?= $p ?>
            </a>
        <?php endfor; ?>
    </div>
<?php endif; ?>

<?php require BASE_PATH . '/components/footer.php'; ?>
