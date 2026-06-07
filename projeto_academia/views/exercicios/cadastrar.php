<?php

require_once '../../config/database.php';
require_once '../../models/Exercicio.php';

$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $db = (new Database())->getConnection();

    $exercicio = new Exercicio($db);

    $exercicio->cadastrar(
        $_POST['nome'],
        $_POST['descricao']
    );

    $mensagem = "Exercício cadastrado com sucesso!";
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Exercício</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:Arial, Helvetica, sans-serif;
            background:#f4f6f9;
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            padding:20px;
        }

        .container{
            width:100%;
            max-width:550px;
        }

        h2{
            text-align:center;
            margin-bottom:20px;
            color:#333;
        }

        form{
            background:#fff;
            padding:30px;
            border-radius:12px;
            box-shadow:0 4px 15px rgba(0,0,0,0.1);
        }

        input,
        textarea{
            width:100%;
            padding:12px;
            border:1px solid #ccc;
            border-radius:8px;
            font-size:15px;
        }

        textarea{
            min-height:120px;
            resize:vertical;
        }

        button{
            width:100%;
            padding:12px;
            border:none;
            border-radius:8px;
            background:#2563eb;
            color:#fff;
            font-size:16px;
            font-weight:bold;
            cursor:pointer;
            transition:0.3s;
        }

        button:hover{
            background:#1d4ed8;
        }

        .sucesso{
            background:#d4edda;
            color:#155724;
            border:1px solid #c3e6cb;
            padding:12px;
            border-radius:8px;
            margin-bottom:15px;
            text-align:center;
        }

    </style>

</head>
<body>

    <div class="container">

        <h2>Cadastrar Exercício</h2>

        <?php if(!empty($mensagem)): ?>
            <div class="sucesso">
                <?= $mensagem ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <input
                type="text"
                name="nome"
                placeholder="Nome do exercício"
                required>

            <br><br>

            <textarea
                name="descricao"
                placeholder="Descrição do exercício"
                required></textarea>

            <br><br>

            <button type="submit">
                Salvar
            </button>

        </form>

    </div>

</body>
</html>