<?php
// config/database.php

define('DB_HOST', 'localhost');
define('DB_NAME', 'controle_financeiro');
define('DB_USER', 'root');
define('DB_PASS', '');

class Database {
    private static $conn = null;

    public static function getConnection() {
        if (self::$conn === null) {
            try {
                self::$conn = new PDO(
                    "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
                    DB_USER,
                    DB_PASS,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false,
                    ]
                );
            } catch (PDOException $e) {
                // In production, log the error instead of showing it
                die("Erro de conexão: " . $e->getMessage());
            }
        }
        return self::$conn;
    }
}
