<?php
// pages/admin/edit_view.php
$page_title = "Edit Pengguna";
require BASE_PATH . '/components/header.php';
?>

<div class="max-w-lg mx-auto">
    <a href="/admin" class="inline-block text-sm text-indigo-600 hover:text-indigo-700 mb-6">&larr; Kembali ke daftar pengguna</a>

    <div class="bg-white p-8 rounded-xl shadow-sm border border-slate-200">
        <h1 class="text-2xl font-bold text-slate-900 mb-6">Edit Pengguna</h1>

        <?php if ($error): ?>
            <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-lg mb-6 text-sm"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <?= csrf_field() ?>

            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-700 mb-1">Nama</label>
                <input type="text" name="name" value="<?= e($old['name']) ?>"
                       class="w-full px-4 py-2 border <?= $validator && $validator->error('name') ? 'border-red-300' : 'border-slate-300' ?> rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition">
                <?php if ($validator && $validator->error('name')): ?>
                    <p class="text-red-600 text-xs mt-1"><?= e($validator->error('name')) ?></p>
                <?php endif; ?>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                <input type="email" name="email" value="<?= e($old['email']) ?>"
                       class="w-full px-4 py-2 border <?= $validator && $validator->error('email') ? 'border-red-300' : 'border-slate-300' ?> rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition">
                <?php if ($validator && $validator->error('email')): ?>
                    <p class="text-red-600 text-xs mt-1"><?= e($validator->error('email')) ?></p>
                <?php endif; ?>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-700 mb-1">Password baru</label>
                <input type="password" name="password"
                       class="w-full px-4 py-2 border <?= $validator && $validator->error('password') ? 'border-red-300' : 'border-slate-300' ?> rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                       placeholder="Kosongkan jika tidak ingin mengubah password">
                <?php if ($validator && $validator->error('password')): ?>
                    <p class="text-red-600 text-xs mt-1"><?= e($validator->error('password')) ?></p>
                <?php else: ?>
                    <p class="text-xs text-slate-400 mt-1">Kosongkan jika tidak ingin mengubah password.</p>
                <?php endif; ?>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-slate-700 mb-1">Role</label>
                <select name="role" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition">
                    <option value="user" <?= $old['role'] === 'user' ? 'selected' : '' ?>>User</option>
                    <option value="admin" <?= $old['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                </select>
            </div>

            <button type="submit" class="w-full bg-indigo-600 text-white font-semibold py-2.5 rounded-lg hover:bg-indigo-700 transition">
                Simpan Perubahan
            </button>
        </form>
    </div>
</div>

<?php require BASE_PATH . '/components/footer.php'; ?>
