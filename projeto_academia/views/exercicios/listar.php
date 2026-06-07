<?php

require_once '../../config/database.php';

$db = (new Database())->getConnection();

$sql = "SELECT * FROM exercicios ORDER BY id DESC";

$stmt = $db->prepare($sql);
$stmt->execute();

$exercicios = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Lista de Exercícios</title>
</head>
<body>

<h2>Exercícios Cadastrados</h2>

<a href="cadastrar.php">Novo Exercício</a>

<hr>

<?php if(count($exercicios) > 0): ?>

    <?php foreach($exercicios as $exercicio): ?>

        <div>

            <h3>
                <?= htmlspecialchars($exercicio['nome']) ?>
            </h3>

            <p>
                <?= htmlspecialchars($exercicio['descricao']) ?>
            </p>

        </div>

        <hr>

    <?php endforeach; ?>

<?php else: ?>

    <p>Nenhum exercício cadastrado.</p>

<?php endif; ?>

</body>
</html>