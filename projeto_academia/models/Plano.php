<?php include "includes/header.php"; ?>
<?php

require_once __DIR__ . '/../config/database.php';

class Plano {

    private $conn;

    public function __construct() {

        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function cadastrar($nome, $valor, $duracao) {

        $sql = "INSERT INTO planos(nome, valor, duracao)
                VALUES(:nome, :valor, :duracao)";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':nome' => $nome,
            ':valor' => $valor,
            ':duracao' => $duracao
        ]);
    }

    public function listar() {

        $sql = "SELECT * FROM planos";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>