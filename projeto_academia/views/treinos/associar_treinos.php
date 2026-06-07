<?php

session_start();

require_once '../../config/database.php';

if (!isset($_SESSION['usuario_id'])) {
    die("Acesso negado.");
}

if ($_SESSION['tipo'] != 'admin') {
    die("Somente professores/admins podem acessar.");
}

$db = (new Database())->getConnection();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $sqlVerifica = "
        SELECT *
        FROM aluno_treinos
        WHERE aluno_id = :aluno_id
        AND treino_id = :treino_id
    ";

    $stmtVerifica = $db->prepare($sqlVerifica);

    $stmtVerifica->execute([
        ':aluno_id' => $_POST['aluno_id'],
        ':treino_id' => $_POST['treino_id']
    ]);

    if ($stmtVerifica->fetch()) {

        $mensagem = "Esse treino já está associado a esse aluno.";

    } else {

        $sql = "
            INSERT INTO aluno_treinos
            (aluno_id, treino_id)
            VALUES
            (:aluno_id, :treino_id)
        ";

        $stmt = $db->prepare($sql);

        $stmt->execute([
            ':aluno_id' => $_POST['aluno_id'],
            ':treino_id' => $_POST['treino_id']
        ]);

        $mensagem = "Treino associado com sucesso!";
    }
}

$sqlAlunos = "
    SELECT id, nome
    FROM usuarios
    WHERE tipo = 'aluno'
    ORDER BY nome
";

$alunos = $db->query($sqlAlunos)->fetchAll(PDO::FETCH_ASSOC);

$sqlTreinos = "
    SELECT id, dia_semana
    FROM treinos
    ORDER BY dia_semana
";

$treinos = $db->query($sqlTreinos)->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Associar Treino</title>
    <style>

        body{
            background:#f4f6f9;
            min-height:100vh;
            justify-content:center;
            align-items:center;
            padding:20px;
            font-family:Arial, Helvetica, sans-serif
        }

        h2{
            color:#1e293b;
            margin-bottom:25px;
        }

        a{
            text-decoration: none;
            color: black;
        }

        select{
            width:100%;
            padding:12px;
            border:1px solid #cbd5e1;
            border-radius:8px;
            font-size:15px;
            margin-bottom:20px;
            transition:0.3s;
        }

        button{
            width:100%;
            padding:14px;
            border:none;
            border-radius:8px;
            background:#2563eb;
            color:white;
            font-size:16px;
            font-weight:bold;
            cursor:pointer;
            transition:0.3s;
        }

        button:hover{
            background:#1d4ed8;
        }

    </style>
</head>

<body>

<h2>Associar Treino ao Aluno</h2>

<?php if(isset($mensagem)): ?>
    <p><?= $mensagem ?></p>
<?php endif; ?>

<form method="POST">

    <label>Aluno:</label>
    <br><br>

    <select name="aluno_id" required>

        <option value="">
            Selecione um aluno
        </option>

        <?php foreach($alunos as $aluno): ?>

            <option value="<?= $aluno['id'] ?>">
                <?= htmlspecialchars($aluno['nome']) ?>
            </option>

        <?php endforeach; ?>

    </select>

    <br><br>

    <label>Dia da Semana:</label>
    <br><br>

    <select name="treino_id" required>

        <option value="">
            Selecione um treino
        </option>

        <?php foreach($treinos as $treino): ?>

            <option value="<?= $treino['id'] ?>">
                <?= htmlspecialchars($treino['dia_semana']) ?>
            </option>

        <?php endforeach; ?>

    </select>

    <br><br>

    <button type="submit">
        Associar Treino
    </button>

</form>

<br>
    <a href="../../public/dashboard.php">
        Voltar ao Dashboard
    </a>


</body>
</html>