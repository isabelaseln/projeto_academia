<?php

session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../views/auth/login.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="/projeto_academia/css/style.css">
    <title>Dashboard</title>
    <style>
        body{
            background:#f4f6f9;
            min-height:100vh;
            padding:40px;
        }

        .hero {
            background: #254bad;
            color: white;
            padding: 80px 20px;
            text-align: center;
            border-radius: 10px;
            margin-bottom: 40px;
        }

        h1{
            margin-bottom:10px;
        }

        p{
            font-size:16px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            border-top: 4px solid #254bad;
            width: 500px;
            height: 120px;
        }

        a{
            text-decoration: none;
            color: black;
        }

        h2{
            color:#1e293b;
            margin-bottom:15px;
        }

        .logout{
            display:inline-block;
            margin-top:20px;
            padding:12px 20px;
            background:#dc2626;
            color:white;
            text-decoration:none;
            border-radius:8px;
            transition:0.3s;
        }

        .logout:hover{
            background:#b91c1c;
        }

        @media(max-width:768px){

            body{
                padding:20px;
            }

            .dashboard-header{
                text-align:center;
            }

        }
    </style>
</head>
<body>
<section class="hero">
    <h1>Dashboard</h1>

    <p>
        Bem-vindo,
        <strong><?= $_SESSION['nome']; ?></strong>
    </p>

    <p>
        Tipo de usuário:
        <strong><?= $_SESSION['tipo']; ?></strong>
    </p>
</section>


<?php if ($_SESSION['tipo'] == 'admin'): ?>
    <h2>Área Administrativa</h2>
<div class="card">
    <ul>

        <li>
            <a href="../views/treinos/listar.php">
                Gerenciar Treinos
            </a>
        </li>
        <br>
        <li>
            <a href="../views/treinos/associar_treinos.php">
                Associar Treino ao Aluno
            </a>
        </li>
        <br>
        <li>
            <a href="../views/exercicios/cadastrar.php">Cadastrar Exercício</a>
        </li>
    </ul>
</div>
<br> 

<?php endif; ?>

<?php if ($_SESSION['tipo'] == 'aluno'): ?>

    <h2>Área do Aluno</h2>

    <ul>

        <li>
            <a href="../views/alunos/meus_treinos.php">
                Meus Treinos
            </a>
        </li>

    </ul>

<?php endif; ?>

    <br>
    <a href="logout.php">
        Sair
    </a>

</body>
</html>
