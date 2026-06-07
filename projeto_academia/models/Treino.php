<?php

class Treino {

    private PDO $conn;
    private string $table = "treinos";

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function listar() {

        $sql = "SELECT * FROM treinos
                ORDER BY id DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscar($id) {

        $sql = "SELECT * FROM treinos
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute([
            ':id' => $id
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function cadastrar($dia_semana, $descricao, $professor_id) {

        $sql = "INSERT INTO treinos
                (dia_semana, descricao, professor_id)
                VALUES
                (:dia_semana, :descricao, :professor_id)";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':dia_semana' => $dia_semana,
            ':descricao' => $descricao,
            ':professor_id' => $professor_id
        ]);
    }

    public function editar($id, $dia_semana, $descricao) {

        $sql = "UPDATE treinos
                SET dia_semana = :dia_semana,
                    descricao = :descricao
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':id' => $id,
            ':dia_semana' => $dia_semana,
            ':descricao' => $descricao
        ]);
    }

    public function excluir($id) {

        $sql = "DELETE FROM treinos
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':id' => $id
        ]);
    }
}
?>