<?php
// core/Validator.php
//
// STRATEGI SANITASI (penting dipahami, bukan cuma dipakai):
// - Semua input string di-trim() otomatis di constructor. Itu satu-satunya
//   "pembersihan" yang dilakukan saat input masuk.
// - Validator INI TIDAK menghapus tag HTML atau karakter aneh dari input
//   (tidak strip_tags otomatis). Alasannya: itu bisa merusak data sah,
//   misal nama "D'Angelo" atau "R&D Manager" — karakter ' dan & itu valid,
//   bukan serangan.
// - Pencegahan XSS dilakukan saat OUTPUT (lihat e() di helper.php), bukan
//   saat input. Setiap kali data ditampilkan ke HTML, WAJIB dibungkus e().
// - Pencegahan SQL Injection dilakukan lewat prepared statement (DB class),
//   bukan lewat sanitasi string.
// - Validasi frontend (JS/HTML5 required, type=email) HANYA untuk kenyamanan
//   user (feedback instan). Validator ini adalah lapisan yang sungguhan
//   dipercaya, karena request bisa datang dari mana saja (curl, Postman,
//   bukan cuma browser) dan melewati semua validasi frontend.

class Validator
{
    private $data;
    private $errors = [];

    private function __construct(array $data) {
        // Trim semua value string — satu-satunya sanitasi otomatis.
        $this->data = array_map(function ($v) {
            return is_string($v) ? trim($v) : $v;
        }, $data);
    }

    public static function make(array $data) {
        return new self($data);
    }

    public function required($field, $label = null) {
        $label = $label ?? $field;
        if (empty($this->data[$field] ?? '')) {
            $this->addError($field, "$label wajib diisi.");
        }
        return $this;
    }

    public function email($field) {
        if (!empty($this->data[$field]) && !filter_var($this->data[$field], FILTER_VALIDATE_EMAIL)) {
            $this->addError($field, "Format email tidak valid.");
        }
        return $this;
    }

    public function min($field, $length, $label = null) {
        $label = $label ?? $field;
        if (!empty($this->data[$field]) && strlen($this->data[$field]) < $length) {
            $this->addError($field, "$label minimal $length karakter.");
        }
        return $this;
    }

    public function max($field, $length, $label = null) {
        $label = $label ?? $field;
        if (!empty($this->data[$field]) && strlen($this->data[$field]) > $length) {
            $this->addError($field, "$label maksimal $length karakter.");
        }
        return $this;
    }

    public function numeric($field, $label = null) {
        $label = $label ?? $field;
        if (!empty($this->data[$field]) && !is_numeric($this->data[$field])) {
            $this->addError($field, "$label harus berupa angka.");
        }
        return $this;
    }

    public function in($field, array $allowed, $label = null) {
        $label = $label ?? $field;
        if (!empty($this->data[$field]) && !in_array($this->data[$field], $allowed, true)) {
            $this->addError($field, "$label tidak valid.");
        }
        return $this;
    }

    // Cek keunikan ke tabel database (dipakai untuk email, dsb).
    // $exceptId dipakai saat edit, supaya user tidak dianggap bentrok dengan dirinya sendiri.
    public function unique($field, $table, $exceptId = null, $label = null) {
        $label = $label ?? $field;
        if (empty($this->data[$field])) {
            return $this;
        }
        $sql = "SELECT id FROM $table WHERE $field = ?";
        $params = [$this->data[$field]];
        if ($exceptId) {
            $sql .= " AND id != ?";
            $params[] = $exceptId;
        }
        if (DB::first($sql, $params)) {
            $this->addError($field, "$label sudah terdaftar.");
        }
        return $this;
    }

    // Simpan error hanya kalau field itu belum punya error (satu pesan per field, yang pertama menang)
    private function addError($field, $message) {
        if (!isset($this->errors[$field])) {
            $this->errors[$field] = $message;
        }
    }

    public function fails() {
        return !empty($this->errors);
    }

    public function error($field) {
        return $this->errors[$field] ?? null;
    }

    public function errors() {
        return $this->errors;
    }

    public function firstError() {
        return $this->errors ? array_values($this->errors)[0] : null;
    }

    // Data yang sudah di-trim, siap dipakai untuk insert/update.
    public function validated() {
        return $this->data;
    }
}
