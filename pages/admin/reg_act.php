<?php
// pages/admin/reg_act.php
// require_admin() sudah dipanggil di reg.php sebelum file ini di-require.

$error = null;
$validator = null;
$old = ['name' => '', 'email' => '', 'role' => 'user'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? '')) {
        $error = "Sesi form sudah tidak valid, silakan coba lagi.";
    } else {
        $role = ($_POST['role'] ?? 'user') === 'admin' ? 'admin' : 'user';
        $old = ['name' => $_POST['name'] ?? '', 'email' => $_POST['email'] ?? '', 'role' => $role];

        $validator = Validator::make($_POST)
            ->required('name', 'Nama')
            ->required('email', 'Email')
            ->email('email')
            ->unique('email', 'users', null, 'Email')
            ->required('password', 'Password')
            ->min('password', 6, 'Password')
            ->in('role', ['admin', 'user'], 'Role');

        if (!$validator->fails()) {
            $data = $validator->validated();
            User::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'password' => password_hash($data['password'], PASSWORD_DEFAULT),
                'role'     => $role,
            ]);

            flash_set("Pengguna \"{$data['name']}\" berhasil ditambahkan.");
            header('Location: /admin');
            exit;
        }
    }
}
