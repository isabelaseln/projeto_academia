<?php include(__DIR__ . "/../includes/header.php"); ?>

<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Usuario.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $database = new Database();
    $conn = $database->getConnection();

    $usuario = new Usuario($conn);

    if ($usuario->cadastrar(
        $_POST['nome'],
        $_POST['email'],
        $_POST['senha'],
        $_POST['tipo']
    )) {

        echo "<p>Usuário cadastrado com sucesso!</p>";

    } else {

        echo "<p>Erro ao cadastrar usuário.</p>";
    }
}
?>

<form method="POST">

    <input
        type="text"
        name="nome"
        placeholder="Nome"
        required>

    <input
        type="email"
        name="email"
        placeholder="Email"
        required>

    <input
        type="password"
        name="senha"
        placeholder="Senha"
        required>
    <select name="tipo" required>
        <option value="aluno">Aluno</option>
        <option value="admin">Professor/Admin</option>
    </select>
    

    <button type="submit">
        Cadastrar
    </button>

</form>