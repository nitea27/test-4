<?php
namespace App\config;

use PDO;
use PDOException;

class Database
{
    private ?PDO $conn = null;
    private array $config;

    public function __construct()
    {
        // Load config details from config.php
        $this->config = require __DIR__ . '/config.php';
    }

    public function connect(): PDO
    {
        if ($this->conn) {
            return $this->conn;
        }

        try {
            $dsn = sprintf(
                "mysql:host=%s;dbname=%s;charset=%s",
                $this->config['host'],
                $this->config['db_name'],
                $this->config['charset']
            );

            $this->conn = new PDO(
                $dsn,
                $this->config['username'],
                $this->config['password']
            );

            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die(json_encode(['error' => $e->getMessage()]));
        }

        return $this->conn;
    }
}
