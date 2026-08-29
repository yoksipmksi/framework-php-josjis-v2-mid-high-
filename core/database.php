<?php
// core/Database.php

require_once __DIR__ . '/config.php';

class DB {
    private static $pdo = null;

    // Method untuk memastikan koneksi terbentuk hanya sekali (Singleton)
    public static function connect() {
        if (self::$pdo === null) {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $options = [
                // Memberitahu PDO untuk melemparkan error (Exception) jika query gagal
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                // Selalu kembalikan hasil query sebagai array asosiatif (misal: $row['nama'])
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                // Matikan simulasi prepared statement untuk keamanan ekstra (murni dari MySQL)
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            // Sengaja TIDAK di-try/catch di sini. Biarkan PDOException lempar ke
            // atas dan ditangani oleh exception handler global (lihat public/index.php)
            // supaya perilakunya konsisten dengan error lain: disamarkan di production,
            // ditampilkan detail di development, dan selalu tercatat di log.
            self::$pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        }
        return self::$pdo;
    }

    // Method pembantu umum: Mengembalikan nilai (SELECT)
    public static function query($sql, $params = []) {
        $stmt = self::connect()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // Method pembantu untuk mengambil SATU baris saja (SELECT LIMIT 1)
    public static function first($sql, $params = []) {
        $stmt = self::connect()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch();
    }

    // Method pembantu untuk perintah yang tidak butuh nilai kembalian (INSERT, UPDATE, DELETE)
    public static function execute($sql, $params = []) {
        $stmt = self::connect()->prepare($sql);
        return $stmt->execute($params);
    }

    // ID auto-increment terakhir setelah INSERT (dipakai Model::create())
    public static function lastInsertId() {
        return self::connect()->lastInsertId();
    }
}
