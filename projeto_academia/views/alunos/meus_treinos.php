<?php

session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SESSION['tipo'] != 'aluno') {
    die("Acesso negado.");
}

require_once '../../config/database.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$db = (new Database())->getConnection();

$sql = "
    SELECT t.*
    FROM treinos t
    INNER JOIN aluno_treinos at
        ON at.treino_id = t.id
    WHERE at.aluno_id = :aluno_id
";

$stmt = $db->prepare($sql);

$stmt->execute([
    ':aluno_id' => $_SESSION['usuario_id']
]);

$treinos = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Dashboard</title>
    <style>
*{
    margin:0;
    padding:6px;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{
    background:#f4f6f9;
    padding:30px;
    color:#333;
}
div{
    border-radius: 10px;
}
h2{
    text-align:center;
    color:#1e293b;
    margin-bottom:30px;
    background-color:#254bad;
    border-radius: 10px;
}

.treino-card{
    background:#fff;
    border-radius:12px;
    padding:20px;
    margin-bottom:25px;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
    border-left:6px solid #2563eb;
}

.treino-card h3{
    color:#2563eb;
    margin-bottom:10px;
}

.treino-card p{
    margin-bottom:10px;
    line-height:1.5;
}

.lista-exercicios{
    list-style:none;
    padding:0;
}

li{
    background:#f8fafc;
    margin-bottom:8px;
    padding:10px;
    border-radius:8px;
    border:1px solid #e2e8f0;
    list-style-type: none;
}

.sem-treino{
    text-align:center;
    background:#fff;
    padding:20px;
    border-radius:10px;
    box-shadow:0 2px 8px rgba(0,0,0,0.1);
}

    </style>
</head>
<body>
        <h2>Meus Treinos</h2>

    <?php if(count($treinos) > 0): ?>

        <?php foreach($treinos as $treino): ?>

            <div class="treino-card" style="border:1px solid #ccc; padding:15px; margin-bottom:20px;">

                <h3>
                    <?= htmlspecialchars($treino['dia_semana']) ?>
                </h3>
                    <br>
                <li>
                    <?= nl2br(htmlspecialchars($treino['descricao'])) ?>
                </li>
                    <br>
                <h4>Exercícios</h4>
<br>
                <?php

                $sqlExercicios = "
                    SELECT
                        e.nome,
                        te.series,
                        te.repeticoes
                    FROM treino_exercicios te
                    INNER JOIN exercicios e
                        ON e.id = te.exercicio_id
                    WHERE te.treino_id = :treino_id
                ";

                $stmtEx = $db->prepare($sqlExercicios);

                $stmtEx->execute([
                    ':treino_id' => $treino['id']
                ]);

                $exercicios = $stmtEx->fetchAll(PDO::FETCH_ASSOC);

                ?>

                <?php if (!empty($exercicios) && count($exercicios) > 0): ?>

                    <?php foreach ($exercicios as $exercicio): ?>
                        <p><?= $exercicio['nome'] ?></p>
                    <?php endforeach; ?>

                <?php else: ?>

                    <p>Nenhum exercício cadastrado.</p>

                <?php endif; ?>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <p class="sem-treino">Você ainda não possui treinos cadastrados.</p>

    <?php endif; ?>
</body>
</html>

