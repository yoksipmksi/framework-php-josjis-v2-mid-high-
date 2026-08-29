<?php
// components/header.php
// Jika halaman tidak mendefinisikan $page_title, gunakan nama default
$title = $page_title ?? 'My Custom Framework';
$flash = flash_get();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?></title>

    <!-- Memanggil CSS hasil compile Tailwind -->
    <!-- Karena public/ adalah root server kita, URL-nya cukup /app.css -->
    <link href="/app.css" rel="stylesheet">
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">

    <!-- Navbar Global (sadar status login & role) -->
    <nav class="bg-white shadow-sm border-b border-slate-200 sticky top-0 z-10">
        <div class="max-w-7xl mx-auto flex justify-between items-center px-6 py-4">
            <a href="/" class="text-xl font-bold text-indigo-600 tracking-tight">TurboVibe</a>

            <div class="flex items-center gap-5 text-sm">
                <a href="/" class="text-slate-600 hover:text-indigo-600 transition">Home</a>

                <?php if (is_logged_in()): ?>
                    <?php if (is_admin()): ?>
                        <a href="/admin" class="text-slate-600 hover:text-indigo-600 transition">Admin</a>
                    <?php endif; ?>

                    <span class="text-slate-300 hidden sm:inline">|</span>
                    <span class="text-slate-500 hidden sm:inline">
                        Halo, <span class="font-medium text-slate-900"><?= e($_SESSION['user_name'] ?? '') ?></span>
                    </span>

                    <form method="POST" action="/logout" class="inline">
                        <?= csrf_field() ?>
                        <button type="submit" class="text-slate-600 hover:text-red-600 transition">Logout</button>
                    </form>
                <?php else: ?>
                    <a href="/login" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Kontainer Utama Konten -->
    <main class="flex-grow max-w-7xl mx-auto w-full p-6">

        <?php if ($flash): ?>
            <div class="mb-6 px-4 py-3 rounded-lg text-sm border <?= $flash['type'] === 'error' ? 'bg-red-50 border-red-200 text-red-600' : 'bg-green-50 border-green-200 text-green-700' ?>">
                <?= e($flash['message']) ?>
            </div>
        <?php endif; ?>
