<?php
// tools/make-resource.php
// CLI generator buat resource CRUD admin baru, mengikuti pola yang sudah
// dipakai di resource "users" (Model + Validator + reg/edit/delete).
//
// Pakai:
//   php tools/make-resource.php products
//
// Ini akan bikin:
//   core/models/Product.php
//   pages/admin/products/{index,reg,reg_act,reg_view,edit,edit_act,edit_view,delete}.php
//
// Setelah digenerate, WAJIB disesuaikan manual:
//   - Nama kolom tabel (name/description contoh, ganti sesuai kebutuhan)
//   - Aturan validasi di reg_act.php / edit_act.php
//   - Bikin tabelnya sendiri di database (lihat database.sql sebagai contoh)

if (php_sapi_name() !== 'cli') {
    exit("Script ini cuma boleh dijalankan lewat CLI (php tools/make-resource.php <nama>).\n");
}

$arg = $argv[1] ?? null;
if (!$arg || !preg_match('#^[a-z][a-z0-9_]*$#', $arg)) {
    exit("Pakai: php tools/make-resource.php <nama_resource_plural_lowercase>\nContoh: php tools/make-resource.php products\n");
}

$table = $arg;                                   // products
$modelName = ucfirst(rtrim($table, 's'));         // Product (asumsi plural sederhana, sesuaikan manual kalau tidak beraturan)
$baseDir = dirname(__DIR__);
$pageDir = "$baseDir/pages/admin/$table";
$modelFile = "$baseDir/core/models/$modelName.php";

if (is_dir($pageDir)) {
    exit("Folder pages/admin/$table sudah ada, hentikan supaya tidak menimpa.\n");
}

mkdir($pageDir, 0755, true);

// --- Model ---
file_put_contents($modelFile, <<<PHP
<?php
// core/models/{$modelName}.php
class {$modelName} extends Model
{
    protected static \$table = '{$table}';
}
PHP
);

// --- index.php ---
file_put_contents("$pageDir/index.php", <<<PHP
<?php
// pages/admin/{$table}/index.php
require_once BASE_PATH . '/core/database.php';
require_admin();

\$page_title = "Kelola " . ucfirst('{$table}');
\$page = (int)(\$_GET['page'] ?? 1);
\$result = {$modelName}::paginate(\$page, 10);
\$items = \$result['items'];

require BASE_PATH . '/components/header.php';
?>

<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Kelola {$modelName}</h1>
    <a href="/admin/{$table}/reg" class="bg-indigo-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-indigo-700 transition">
        + Tambah
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
            <tr>
                <!-- TODO: sesuaikan kolom tabel dengan skema {$table} kamu -->
                <th class="px-6 py-3">Nama</th>
                <th class="px-6 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
        <?php if (empty(\$items)): ?>
            <tr><td colspan="2" class="px-6 py-8 text-center text-slate-400">Belum ada data.</td></tr>
        <?php endif; ?>
        <?php foreach (\$items as \$item): ?>
            <tr>
                <td class="px-6 py-4 font-medium text-slate-900"><?= e(\$item['name'] ?? '') ?></td>
                <td class="px-6 py-4 text-right">
                    <a href="/admin/{$table}/edit?id=<?= (int)\$item['id'] ?>" class="text-indigo-600 hover:text-indigo-700 font-medium mr-3">Edit</a>
                    <form method="POST" action="/admin/{$table}/delete" class="inline" onsubmit="return confirm('Hapus data ini?');">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int)\$item['id'] ?>">
                        <button type="submit" class="text-red-600 hover:text-red-700 font-medium">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require BASE_PATH . '/components/footer.php'; ?>
PHP
);

// --- reg.php ---
file_put_contents("$pageDir/reg.php", <<<PHP
<?php
// pages/admin/{$table}/reg.php
require_once BASE_PATH . '/core/database.php';
require_admin();

require __DIR__ . '/reg_act.php';
require __DIR__ . '/reg_view.php';
PHP
);

// --- reg_act.php ---
file_put_contents("$pageDir/reg_act.php", <<<PHP
<?php
// pages/admin/{$table}/reg_act.php
\$error = null;
\$validator = null;
\$old = ['name' => ''];

if (\$_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify(\$_POST['csrf_token'] ?? '')) {
        \$error = "Sesi form sudah tidak valid, silakan coba lagi.";
    } else {
        \$old = ['name' => \$_POST['name'] ?? ''];

        // TODO: sesuaikan aturan validasi dengan kolom {$table} yang sebenarnya
        \$validator = Validator::make(\$_POST)
            ->required('name', 'Nama');

        if (!\$validator->fails()) {
            \$data = \$validator->validated();
            {$modelName}::create([
                'name' => \$data['name'],
            ]);

            flash_set("Data berhasil ditambahkan.");
            header('Location: /admin/{$table}');
            exit;
        }
    }
}
PHP
);

// --- reg_view.php ---
file_put_contents("$pageDir/reg_view.php", <<<PHP
<?php
// pages/admin/{$table}/reg_view.php
\$page_title = "Tambah " . ucfirst('{$table}');
require BASE_PATH . '/components/header.php';
?>

<div class="max-w-lg mx-auto">
    <a href="/admin/{$table}" class="inline-block text-sm text-indigo-600 hover:text-indigo-700 mb-6">&larr; Kembali</a>

    <div class="bg-white p-8 rounded-xl shadow-sm border border-slate-200">
        <h1 class="text-2xl font-bold text-slate-900 mb-6">Tambah Data</h1>

        <?php if (\$error): ?>
            <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-lg mb-6 text-sm"><?= e(\$error) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <?= csrf_field() ?>

            <div class="mb-6">
                <label class="block text-sm font-medium text-slate-700 mb-1">Nama</label>
                <input type="text" name="name" value="<?= e(\$old['name']) ?>"
                       class="w-full px-4 py-2 border <?= \$validator && \$validator->error('name') ? 'border-red-300' : 'border-slate-300' ?> rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition">
                <?php if (\$validator && \$validator->error('name')): ?>
                    <p class="text-red-600 text-xs mt-1"><?= e(\$validator->error('name')) ?></p>
                <?php endif; ?>
            </div>

            <button type="submit" class="w-full bg-indigo-600 text-white font-semibold py-2.5 rounded-lg hover:bg-indigo-700 transition">
                Simpan
            </button>
        </form>
    </div>
</div>

<?php require BASE_PATH . '/components/footer.php'; ?>
PHP
);

// --- edit.php ---
file_put_contents("$pageDir/edit.php", <<<PHP
<?php
// pages/admin/{$table}/edit.php
require_once BASE_PATH . '/core/database.php';
require_admin();

\$id = (int)(\$_GET['id'] ?? 0);
\$item = {$modelName}::find(\$id);

if (!\$item) {
    http_response_code(404);
    \$page_title = "Data Tidak Ditemukan";
    require BASE_PATH . '/components/header.php';
    echo '<div class="bg-white p-8 rounded-xl shadow-sm border border-slate-200 text-center max-w-lg mx-auto mt-10">';
    echo '<h1 class="text-2xl font-bold text-slate-900 mb-2">404</h1>';
    echo '<p class="text-slate-500">Data tidak ditemukan.</p>';
    echo '<a href="/admin/{$table}" class="inline-block mt-4 text-indigo-600 hover:text-indigo-700">&larr; Kembali</a>';
    echo '</div>';
    require BASE_PATH . '/components/footer.php';
    exit;
}

require __DIR__ . '/edit_act.php';
require __DIR__ . '/edit_view.php';
PHP
);

// --- edit_act.php ---
file_put_contents("$pageDir/edit_act.php", <<<PHP
<?php
// pages/admin/{$table}/edit_act.php
// \$item dan \$id sudah tersedia dari edit.php.

\$error = null;
\$validator = null;
\$old = ['name' => \$item['name']];

if (\$_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify(\$_POST['csrf_token'] ?? '')) {
        \$error = "Sesi form sudah tidak valid, silakan coba lagi.";
    } else {
        \$old = ['name' => \$_POST['name'] ?? ''];

        \$validator = Validator::make(\$_POST)
            ->required('name', 'Nama');

        if (!\$validator->fails()) {
            \$data = \$validator->validated();
            {$modelName}::update(\$id, ['name' => \$data['name']]);

            flash_set("Data berhasil diperbarui.");
            header('Location: /admin/{$table}');
            exit;
        }
    }
}
PHP
);

// --- edit_view.php ---
file_put_contents("$pageDir/edit_view.php", <<<PHP
<?php
// pages/admin/{$table}/edit_view.php
\$page_title = "Edit Data";
require BASE_PATH . '/components/header.php';
?>

<div class="max-w-lg mx-auto">
    <a href="/admin/{$table}" class="inline-block text-sm text-indigo-600 hover:text-indigo-700 mb-6">&larr; Kembali</a>

    <div class="bg-white p-8 rounded-xl shadow-sm border border-slate-200">
        <h1 class="text-2xl font-bold text-slate-900 mb-6">Edit Data</h1>

        <?php if (\$error): ?>
            <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-lg mb-6 text-sm"><?= e(\$error) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <?= csrf_field() ?>

            <div class="mb-6">
                <label class="block text-sm font-medium text-slate-700 mb-1">Nama</label>
                <input type="text" name="name" value="<?= e(\$old['name']) ?>"
                       class="w-full px-4 py-2 border <?= \$validator && \$validator->error('name') ? 'border-red-300' : 'border-slate-300' ?> rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition">
                <?php if (\$validator && \$validator->error('name')): ?>
                    <p class="text-red-600 text-xs mt-1"><?= e(\$validator->error('name')) ?></p>
                <?php endif; ?>
            </div>

            <button type="submit" class="w-full bg-indigo-600 text-white font-semibold py-2.5 rounded-lg hover:bg-indigo-700 transition">
                Simpan Perubahan
            </button>
        </form>
    </div>
</div>

<?php require BASE_PATH . '/components/footer.php'; ?>
PHP
);

// --- delete.php ---
file_put_contents("$pageDir/delete.php", <<<PHP
<?php
// pages/admin/{$table}/delete.php
require_once BASE_PATH . '/core/database.php';
require_admin();

if (\$_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_verify(\$_POST['csrf_token'] ?? '')) {
    http_response_code(400);
    exit('Permintaan tidak valid.');
}

\$id = (int)(\$_POST['id'] ?? 0);
{$modelName}::delete(\$id);
flash_set('Data berhasil dihapus.');
header('Location: /admin/{$table}');
exit;
PHP
);

echo "Berhasil dibuat:\n";
echo "  core/models/{$modelName}.php\n";
echo "  pages/admin/{$table}/ (index, reg, reg_act, reg_view, edit, edit_act, edit_view, delete)\n";
echo "\nLangkah selanjutnya (WAJIB, tidak otomatis):\n";
echo "  1. Buat tabel '{$table}' di database (lihat database.sql sebagai contoh)\n";
echo "  2. Sesuaikan kolom form & validasi di reg_act.php / edit_act.php / view-nya\n";
echo "  3. Tambah link menu ke /admin/{$table} di navigasi kalau perlu\n";
