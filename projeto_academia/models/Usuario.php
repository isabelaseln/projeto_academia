<?php

class Usuario {
    
    private PDO $conn;
    private string $table = "usuarios";

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function cadastrar($nome, $email, $senha, $tipo) {

        $sql = "INSERT INTO {$this->table}
                (nome, email, senha, tipo)
                VALUES
                (:nome, :email, :senha, :tipo)";

        $stmt = $this->conn->prepare($sql);

        $hash = password_hash($senha, PASSWORD_DEFAULT);

        return $stmt->execute([
            ":nome" => $nome,
            ":email" => $email,
            ":senha" => $hash,
            ":tipo" => $tipo
        ]);
    }

    public function login($email, $senha) {

        $sql = "SELECT * FROM {$this->table}
                WHERE email = :email";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute([
            ":email" => $email
        ]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($senha, $user['senha'])) {
            return $user;
        }

        return false;
    }
}