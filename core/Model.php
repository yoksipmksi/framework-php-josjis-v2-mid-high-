<?php
// core/Model.php
// Base class buat query dasar (all/find/create/update/delete/paginate) supaya
// tidak ditulis ulang tiap resource. BUKAN ORM — tidak ada relasi, tidak ada
// query builder chainable kompleks. Sengaja tetap tipis: kalau butuh query
// spesifik, tetap boleh (dan sebaiknya) pakai DB::query() langsung di
// method tambahan pada model turunannya.

abstract class Model
{
    protected static $table;
    protected static $primaryKey = 'id';

    public static function all($orderBy = null) {
        $orderBy = $orderBy ?? static::$primaryKey . ' DESC';
        return DB::query("SELECT * FROM " . static::$table . " ORDER BY $orderBy");
    }

    public static function find($id) {
        return DB::first(
            "SELECT * FROM " . static::$table . " WHERE " . static::$primaryKey . " = ?",
            [$id]
        );
    }

    public static function count() {
        $row = DB::first("SELECT COUNT(*) as total FROM " . static::$table);
        return (int)($row['total'] ?? 0);
    }

    // Pagination sederhana. $page mulai dari 1.
    public static function paginate($page = 1, $perPage = 10, $orderBy = null) {
        $orderBy = $orderBy ?? static::$primaryKey . ' DESC';
        $page = max(1, (int)$page);
        $offset = ($page - 1) * $perPage;

        $total = static::count();
        $lastPage = max(1, (int)ceil($total / $perPage));

        $items = DB::query(
            "SELECT * FROM " . static::$table . " ORDER BY $orderBy LIMIT ? OFFSET ?",
            [$perPage, $offset]
        );

        return [
            'items'        => $items,
            'total'        => $total,
            'current_page' => $page,
            'last_page'    => $lastPage,
            'per_page'     => $perPage,
        ];
    }

    // $data: array asosiatif ['kolom' => nilai]. Ambil dari Validator::validated().
    public static function create(array $data) {
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        DB::execute(
            "INSERT INTO " . static::$table . " ($columns) VALUES ($placeholders)",
            array_values($data)
        );
        return DB::lastInsertId();
    }

    public static function update($id, array $data) {
        $set = implode(', ', array_map(function ($col) { return "$col = ?"; }, array_keys($data)));
        DB::execute(
            "UPDATE " . static::$table . " SET $set WHERE " . static::$primaryKey . " = ?",
            [...array_values($data), $id]
        );
    }

    public static function delete($id) {
        DB::execute(
            "DELETE FROM " . static::$table . " WHERE " . static::$primaryKey . " = ?",
            [$id]
        );
    }
}
