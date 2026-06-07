<?php

require_once __DIR__ . '/../models/Aluno.php';

$aluno = new Aluno();

$acao = $_GET['acao'] ?? '';

if($acao == 'cadastrar') {

    $aluno->cadastrar(
        $_POST['nome'],
        $_POST['idade'],
        $_POST['telefone'],
        $_POST['plano_id']
    );

    header("Location: ../views/alunos/listar.php");
}

if($acao == 'excluir') {

    $aluno->excluir($_GET['id']);

    header("Location: ../views/alunos/listar.php");
}
?>