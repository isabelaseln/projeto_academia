<?php

require_once '../../config/database.php';
require_once '../../models/Treino.php';

$db = (new Database())->getConnection();
$treino = new Treino($db);

$dados = $treino->listar();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Treinos</title>
    <style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{
    background:#f4f6f9;
    padding:40px;
}

.btn-novo{
    display:inline-block;
    background:#2563eb;
    color:white;
    text-decoration:none;
    padding:12px 20px;
    border-radius:8px;
    margin-bottom:20px;
    transition:0.3s;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
    border-radius:10px;
    overflow:hidden;
    box-shadow:0 3px 15px rgba(0,0,0,0.08);
}

th{
    padding:15px;
    text-align:left;
}

td{
    padding:15px;
    border-bottom:1px solid #e5e7eb;
}

tr:hover{
    background:#f8fafc;
}

/* RESPONSIVO */
@media(max-width:768px){

    body{
        padding:15px;
    }

    table{
        display:block;
        overflow-x:auto;
    }

    .btn-novo{
        display:inline-block;
        background:#2563eb;
        color:white;
        text-decoration:none;
        padding:12px 20px;
        border-radius:8px;
        margin-bottom:20px;
        transition:0.3s;
    }

}
    </style>
</head>
<body>
    <h2>Lista de Treinos</h2>
    <br>
    <a href="cadastrar.php" class="btn-novo">Novo Treino</a>

    <table border="1">

    <tr>
        <th>ID</th>
        <th>Dia da Semana</th>
        <th>Descrição</th>
        <th>Exercícios</th>
        <th>Ações</th>
    </tr>

    <?php foreach($dados as $item): ?>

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
        ':treino_id' => $item['id']
    ]);

    $exercicios = $stmtEx->fetchAll(PDO::FETCH_ASSOC);

    ?>

    <tr>

        <td><?= $item['id'] ?></td>

        <td><?= htmlspecialchars($item['dia_semana']) ?></td>

        <td><?= htmlspecialchars($item['descricao']) ?></td>

        <td>

            <?php if(count($exercicios) > 0): ?>

                <?php foreach($exercicios as $exercicio): ?>

                    <div style="margin-bottom:5px;">

                        <strong>
                            <?= htmlspecialchars($exercicio['nome']) ?>
                        </strong>

                        -
                        <?= $exercicio['series'] ?> séries

                        x

                        <?= $exercicio['repeticoes'] ?> repetições

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                Nenhum exercício

            <?php endif; ?>

        </td>

        <td>

            <a href="editar.php?id=<?= $item['id'] ?>">
                Editar
            </a>

            |

            <a href="../../controllers/TreinoController.php?action=excluir&id=<?= $item['id'] ?>">
                Excluir
            </a>

        </td>

    </tr>

    <?php endforeach; ?>

</table>
    </html>
</body>