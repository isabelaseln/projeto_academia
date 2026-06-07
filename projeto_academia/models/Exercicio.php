<?php

class Exercicio {

    private PDO $conn;
    private string $table = "exercicios";

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function listar() {

        $sql = "SELECT * FROM {$this->table}
                ORDER BY id DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscar($id) {

        $sql = "SELECT * FROM {$this->table}
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute([
            ':id' => $id
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function cadastrar($nome, $descricao) {

        $sql = "INSERT INTO {$this->table}
                (nome, descricao)
                VALUES
                (:nome, :descricao)";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':nome' => $nome,
            ':descricao' => $descricao
        ]);
    }

    public function editar($id, $nome, $descricao) {

        $sql = "UPDATE {$this->table}
                SET nome = :nome,
                    descricao = :descricao
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':id' => $id,
            ':nome' => $nome,
            ':descricao' => $descricao
        ]);
    }

    public function excluir($id) {

        $sql = "DELETE FROM {$this->table}
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':id' => $id
        ]);
    }
}
?>