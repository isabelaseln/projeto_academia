<?php include "includes/header.php"; ?>
<?php

require_once __DIR__ . '/../config/database.php';

class Aluno {

    private $conn;

    public function __construct() {

        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function cadastrar($nome, $idade, $telefone, $plano_id) {

        $sql = "INSERT INTO alunos(nome, idade, telefone, plano_id)
                VALUES(:nome, :idade, :telefone, :plano_id)";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':nome' => $nome,
            ':idade' => $idade,
            ':telefone' => $telefone,
            ':plano_id' => $plano_id
        ]);
    }

    public function listar() {

        $sql = "SELECT * FROM alunos";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function excluir($id) {

        $sql = "DELETE FROM alunos WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':id' => $id
        ]);
    }
}
?>