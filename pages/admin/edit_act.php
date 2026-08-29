<?php
// pages/admin/edit_act.php
// $user dan $id sudah tersedia dari edit.php.

$error = null;
$validator = null;
$old = ['name' => $user['name'], 'email' => $user['email'], 'role' => $user['role']];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? '')) {
        $error = "Sesi form sudah tidak valid, silakan coba lagi.";
    } else {
        $password = $_POST['password'] ?? ''; // kosong = password tidak diganti
        $role = ($_POST['role'] ?? 'user') === 'admin' ? 'admin' : 'user';
        $old = ['name' => $_POST['name'] ?? '', 'email' => $_POST['email'] ?? '', 'role' => $role];

        $validator = Validator::make($_POST)
            ->required('name', 'Nama')
            ->required('email', 'Email')
            ->email('email')
            ->unique('email', 'users', $id, 'Email')
            ->in('role', ['admin', 'user'], 'Role');

        if ($password !== '') {
            $validator->min('password', 6, 'Password');
        }

        // Cegah menurunkan role admin terakhir jadi user biasa
        if (!$validator->fails() && $user['role'] === 'admin' && $role === 'user' && User::countByRole('admin') <= 1) {
            $error = "Tidak bisa mengubah role admin terakhir.";
        }

        if (!$validator->fails() && !$error) {
            $data = $validator->validated();
            $update = ['name' => $data['name'], 'email' => $data['email'], 'role' => $role];
            if ($password !== '') {
                $update['password'] = password_hash($password, PASSWORD_DEFAULT);
            }
            User::update($id, $update);

            // Kalau admin sedang mengedit akun sendiri, sinkronkan sesi
            if ($id === (int)$_SESSION['user_id']) {
                $_SESSION['user_name'] = $data['name'];
                $_SESSION['role'] = $role;
            }

            flash_set("Pengguna \"{$data['name']}\" berhasil diperbarui.");
            header('Location: /admin');
            exit;
        }
    }
}
