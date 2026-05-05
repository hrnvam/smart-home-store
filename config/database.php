<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'smarthome_store');
define('DB_USER', 'root');
define('DB_PASS', 'root');
define('DB_CHARSET', 'utf8mb4');

define('APP_NAME', 'SmartHome Store');
define('APP_URL', 'http://localhost:8888/smart-home-store');
define('CATALOG_PATH', __DIR__ . '/../data/catalog.json');

class Database {
    private static ?PDO $instance = null;
 
    public static function getInstance(): PDO {
        if (self::$instance === null) {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
            try {
                self::$instance = new PDO($dsn, DB_USER, DB_PASS, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $e) {
                die(json_encode(['error' => 'DB Connection failed: ' . $e->getMessage()]));
            }
        }
        return self::$instance;
    }
}