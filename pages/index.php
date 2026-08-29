<?php
// pages/index.php

// 1. Tentukan variabel khusus untuk halaman ini (Opsional)
$page_title = "Beranda | Framework Cepat";

// 2. Panggil Header
require BASE_PATH . '/components/header.php';
?>

<!-- 3. Tulis Konten Halaman Anda Menggunakan Tailwind -->
<div class="bg-white p-8 rounded-xl shadow-sm border border-slate-100 text-center py-20 mt-10">
    <h1 class="text-4xl font-extrabold text-slate-900 mb-4">
        Framework Custom Berhasil Berjalan! 🚀
    </h1>
    <p class="text-lg text-slate-600 mb-8 max-w-2xl mx-auto">
        Struktur Page-Based, PDO Database, dan Tailwind CSS telah terintegrasi sempurna. Tidak ada lagi lompat-lompat file yang membingungkan.
    </p>
    
    <div class="flex justify-center gap-4">
        <?php if (is_admin()): ?>
            <a href="/admin" class="bg-indigo-600 text-white px-6 py-3 rounded-lg font-medium hover:bg-indigo-700 shadow-sm transition">
                Buka Panel Admin
            </a>
        <?php elseif (is_logged_in()): ?>
            <span class="text-slate-500 px-6 py-3">Anda sudah masuk sebagai <?= e($_SESSION['user_name'] ?? '') ?></span>
        <?php else: ?>
            <a href="/login" class="bg-indigo-600 text-white px-6 py-3 rounded-lg font-medium hover:bg-indigo-700 shadow-sm transition">
                Masuk ke Akun
            </a>
        <?php endif; ?>
    </div>
</div>

<?php
// 4. Panggil Footer
require BASE_PATH . '/components/footer.php';
?>