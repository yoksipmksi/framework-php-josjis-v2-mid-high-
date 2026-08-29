<?php
// tests/run.php
// Test super ringan tanpa PHPUnit/dependency apa pun — cukup buat awal-awal
// menjaga fungsi-fungsi kritis (Validator, CSRF) tidak rusak tanpa sadar.
// Jalankan: php tests/run.php

define('BASE_PATH', dirname(__DIR__));
require_once BASE_PATH . '/core/helper.php';
require_once BASE_PATH . '/core/Validator.php';
session_start();

$passed = 0;
$failed = 0;

function assert_true($condition, $label) {
    global $passed, $failed;
    if ($condition) {
        echo "  OK   - $label\n";
        $passed++;
    } else {
        echo "  GAGAL - $label\n";
        $failed++;
    }
}

echo "=== Validator ===\n";

$v = Validator::make(['name' => '', 'email' => 'bukan-email']);
$v->required('name', 'Nama')->email('email');
assert_true($v->fails(), 'Field kosong & email tidak valid -> fails() = true');
assert_true($v->error('name') !== null, 'Pesan error untuk field "name" ada');
assert_true($v->error('email') !== null, 'Pesan error untuk field "email" ada');

$v2 = Validator::make(['name' => 'Budi', 'email' => 'budi@example.com']);
$v2->required('name')->email('email');
assert_true(!$v2->fails(), 'Data valid -> fails() = false');

$v3 = Validator::make(['name' => '  Ada Spasi  ']);
$v3->required('name');
assert_true($v3->validated()['name'] === 'Ada Spasi', 'Input di-trim otomatis');

$v4 = Validator::make(['password' => '123']);
$v4->min('password', 6, 'Password');
assert_true($v4->fails(), 'Password kurang dari minimal -> fails() = true');

$v5 = Validator::make(['role' => 'superuser']);
$v5->in('role', ['admin', 'user'], 'Role');
assert_true($v5->fails(), 'Role di luar daftar diizinkan -> fails() = true');

echo "\n=== CSRF ===\n";
$token = csrf_token();
assert_true(is_string($token) && strlen($token) === 64, 'csrf_token() menghasilkan token 64 karakter (32 byte hex)');
assert_true(csrf_verify($token) === true, 'csrf_verify() dengan token benar -> true');
assert_true(csrf_verify('token-salah') === false, 'csrf_verify() dengan token salah -> false');
assert_true(csrf_verify('') === false, 'csrf_verify() dengan token kosong -> false');

echo "\n=== e() (escaping) ===\n";
assert_true(e('<script>alert(1)</script>') === '&lt;script&gt;alert(1)&lt;/script&gt;', 'e() meng-escape tag HTML');
assert_true(e(null) === '', 'e() aman dipanggil dengan null');

echo "\n----------------------------------------\n";
echo "Total: " . ($passed + $failed) . ", Lolos: $passed, Gagal: $failed\n";
exit($failed > 0 ? 1 : 0);
