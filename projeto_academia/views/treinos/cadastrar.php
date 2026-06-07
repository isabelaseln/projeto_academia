<?php

session_start();

require_once '../../config/database.php';
require_once '../../models/Treino.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $db = (new Database())->getConnection();

    $treino = new Treino($db);

    $treino->cadastrar(
        $_POST['nome'],
        $_POST['descricao'],
        $_SESSION['usuario_id']
    );

    echo "Treino cadastrado com sucesso!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Treino</title>
    <style>
        /* Reset básico */
*{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, Helvetica, sans-serif;
}

body{
    background: #f4f6f9;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    padding: 20px;
}

.form-container{
    background: #fff;
    width: 800%;
    max-width: 500px;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

h2{
    text-align: center;
    color: #333;
    margin-bottom: 25px;
}

label{
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
    color: #555;
}

input[type="text"],
textarea{
    width: 100%;
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 15px;
    transition: 0.3s;
}


textarea{
    min-height: 120px;
    resize: vertical;
}

button{
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 8px;
    background: #007bff;
    color: white;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

button:hover{
    background: #0056b3;
}

    </style>
</head>
<body>
    <h2>Cadastrar Treino</h2>

    <form method="POST">

        <label>Dia da Semana</label>
        <br>
        <input type="text" name="nome" required>

        <br><br>

        <label>Tipo de Treino</label>
        <br>
        <textarea name="descricao" required></textarea>

        <br><br>

        <button type="submit">
            Salvar Treino
        </button>

    </form>
</body>
</html>
