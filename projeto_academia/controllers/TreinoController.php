```php
<?php

require_once '../config/database.php';
require_once '../models/Treino.php';

$db = (new Database())->getConnection();
$treino = new Treino($db);

if(
    isset($_GET['action']) &&
    $_GET['action'] == 'excluir'
) {

    $treino->excluir($_GET['id']);

    header(
        "Location: ../views/treinos/listar.php"
    );

    exit;
}
?>