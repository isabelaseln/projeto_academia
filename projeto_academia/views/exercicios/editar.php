```php
<?php

require_once '../../config/database.php';
require_once '../../models/Exercicio.php';

$db = (new Database())->getConnection();

$exercicio = new Exercicio($db);

$id = $_GET['id'];

if($_SERVER['REQUEST_METHOD'] == 'POST') {

    $exercicio->editar(
        $id,
        $_POST['nome'],
        $_POST['descricao']
    );

    header("Location: listar.php");
    exit;
}

$item = $exercicio->buscar($id);
?>

<h2>Editar Exercício</h2>

<form method="POST">

    <input
        type="text"
        name="nome"
        value="<?= $item['nome'] ?>"
        required>

    <br><br>

    <textarea
        name="descricao"
        required><?= $item['descricao'] ?></textarea>

    <br><br>

    <button type="submit">
        Atualizar
    </button>

</form>