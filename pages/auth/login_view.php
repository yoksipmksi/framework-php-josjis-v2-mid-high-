<?php
// pages/auth/login_view.php

$page_title = "Masuk ke Aplikasi";
require BASE_PATH . '/components/header.php';
?>

<div class="flex items-center justify-center min-h-[70vh]">
    <div class="bg-white p-8 rounded-xl shadow-sm border border-slate-200 w-full max-w-md">
        
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-slate-900">Selamat Datang Kembali</h1>
            <p class="text-slate-500 mt-1">Silakan masuk ke akun Anda</p>
        </div>

        <!-- Tampilkan alert jika ada error dari login_action.php -->
        <?php if ($error): ?>
            <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-lg mb-6 text-sm">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <!-- Formulir Login -->
        <form method="POST" action="">
            <?= csrf_field() ?>
            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                <input type="email" name="email" 
                       value="<?= e($email_lama) ?>" 
                       class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition" 
                       placeholder="nama@email.com">
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                <input type="password" name="password" 
                       class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition" 
                       placeholder="••••••••">
            </div>

            <button type="submit" class="w-full bg-indigo-600 text-white font-semibold py-2.5 rounded-lg hover:bg-indigo-700 transition">
                Masuk
            </button>
        </form>

    </div>
</div>

<?php require BASE_PATH . '/components/footer.php'; ?>