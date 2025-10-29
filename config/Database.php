<?php
namespace App\config;

use PDO;
use PDOException;

class Database
{
    private string $host = "localhost";
    private string $db_name = "test_db";
    private string $username = "root";
    private string $password = "";
    private ?PDO $conn = null;

    public function connect(): PDO
    {
        if ($this->conn) return $this->conn;

        try {
            $this->conn = new PDO(
                "mysql:host={$this->host};dbname={$this->db_name};charset=utf8",
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die(json_encode(['error' => $e->getMessage()]));
        }

        return $this->conn;
    }
}
