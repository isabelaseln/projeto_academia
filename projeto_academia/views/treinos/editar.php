<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Treino.php';
require_once __DIR__ . '/../../models/Exercicio.php';

$db = (new Database())->getConnection();

$treino = new Treino($db);

$id = $_GET['id'];

if(isset($_POST['atualizar_treino'])) {

    $treino->editar(
        $id,
        $_POST['dia_semana'],
        $_POST['descricao']
    );

    header("Location: listar.php");
    exit;
}

if(isset($_POST['adicionar_exercicio'])) {

    $sqlVerifica = "
        SELECT *
        FROM treino_exercicios
        WHERE treino_id = :treino_id
        AND exercicio_id = :exercicio_id
    ";

    $stmtVerifica = $db->prepare($sqlVerifica);

    $stmtVerifica->execute([
        ':treino_id' => $id,
        ':exercicio_id' => $_POST['exercicio_id']
    ]);

    if($stmtVerifica->fetch()) {

        $mensagem = "Esse exercício já está associado a este treino.";

    } else {

        $sql = "
            INSERT INTO treino_exercicios
            (treino_id, exercicio_id, series, repeticoes)
            VALUES
            (:treino_id, :exercicio_id, :series, :repeticoes)
        ";

        $stmt = $db->prepare($sql);

        $stmt->execute([
            ':treino_id' => $id,
            ':exercicio_id' => $_POST['exercicio_id'],
            ':series' => $_POST['series'],
            ':repeticoes' => $_POST['repeticoes']
        ]);

        $mensagem = "Exercício adicionado ao treino!";
    }
}

$item = $treino->buscar($id);
// echo "<pre>";
// var_dump($id);
// var_dump($item);
// echo "</pre>";
// exit;

$exercicioModel = new Exercicio($db);
$exercicios = $exercicioModel->listar();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar/Adicionar</title>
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
input{
    width:80%;
    padding:12px;
    border:1px solid #cbd5e1;
    border-radius:8px;
    font-size:15px;
    margin-bottom:20px;
    transition:0.3s;
}

textarea{
    width:80%;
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
    
</body>
</html>
<h2>Editar Treino</h2>

<form method="POST">

    <input
        type="text"
        name="dia_semana"
        placeholder="Dia da Semana"
        value="<?= htmlspecialchars($item['dia_semana']) ?>"
        required>

    <br><br>

    <textarea
        name="descricao"
        placeholder="Descrição"
        required><?= htmlspecialchars($item['descricao']) ?></textarea>

    <br><br>

    <button type="submit" name="atualizar_treino">
        Atualizar Treino
    </button>

</form>

<hr>

<h3>Adicionar Exercício ao Treino</h3>

<?php if(isset($mensagem)): ?>
    <p><?= $mensagem ?></p>
<?php endif; ?>

<form method="POST">

    <label>Exercício:</label>
    <br><br>

    <select name="exercicio_id" required>

        <option value="">
            Selecione
        </option>

        <?php foreach($exercicios as $exercicio): ?>

            <option value="<?= $exercicio['id'] ?>">
                <?= htmlspecialchars($exercicio['nome']) ?>
            </option>

        <?php endforeach; ?>

    </select>

    <br><br>

    <input
        type="number"
        name="series"
        placeholder="Séries"
        required>

    <br><br>

    <input
        type="number"
        name="repeticoes"
        placeholder="Repetições"
        required>

    <br><br>

    <button type="submit" name="adicionar_exercicio">
        Adicionar Exercício
    </button>

</form>