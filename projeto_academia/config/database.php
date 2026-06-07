<?php

class Database {
    private string $host = "localhost";
    private string $db_name = "academia";
    private string $username = "root";
    private string $password = "";

    public ?PDO $conn;

    public function getConnection(): PDO {
        $this->conn = null;

        try {
            $this->conn = new PDO(
            "mysql:host={$this->host};port=3307;dbname={$this->db_name};charset=utf8",
            $this->username,
            $this->password
);

            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        } catch (PDOException $e) {
            echo "Erro: " . $e->getMessage();
        }

        return $this->conn;
    }
}