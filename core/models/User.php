<?php
// core/models/User.php
class User extends Model
{
    protected static $table = 'users';

    // Method spesifik User yang tidak ada di base Model (query khusus)
    public static function findByEmail($email) {
        return DB::first("SELECT * FROM users WHERE email = ?", [$email]);
    }

    public static function countByRole($role) {
        $row = DB::first("SELECT COUNT(*) as total FROM users WHERE role = ?", [$role]);
        return (int)($row['total'] ?? 0);
    }
}
