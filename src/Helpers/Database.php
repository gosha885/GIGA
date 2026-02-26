<?php
/**
 * Database Connection Singleton
 * Manages PDO connection with prepared statements
 */

namespace Helpers;

use PDO;
use PDOException;

class Database
{
    private static ?Database $instance = null;
    private PDO $pdo;

    private function __construct()
    {
        $config = include __DIR__ . '/../../config/database.php';
        
        try {
            $dsn = "mysql:host={$config['host']}:{$config['port']};dbname={$config['database']};charset={$config['charset']}";
            
            $this->pdo = new PDO(
                $dsn,
                $config['username'],
                $config['password'],
                $config['options']
            );
        } catch (PDOException $e) {
            die('Database connection error: ' . $e->getMessage());
        }
    }

    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection(): PDO
    {
        return $this->pdo;
    }

    private function __clone() {}
    private function __wakeup() {}
}
