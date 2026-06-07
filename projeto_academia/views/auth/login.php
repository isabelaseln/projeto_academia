<?php include(__DIR__ . "/../includes/header.php"); 

session_start();


require_once '../../controllers/AuthController.php';
require_once '../../helpers/csrf.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {


    $auth = new AuthController();

    $auth->login(
        $_POST['email'],
        $_POST['senha'],
        $_POST['csrf_token']
    );
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login - StrongFit</title>

    <link rel="stylesheet" href="/projeto_academia/css/style.css">
</head>

<body>

    <div class="login-container">
        

        <form method="POST" class="login-box">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= generateToken(); ?>">

            <h1>Login</h1>

            <input
                type="email"
                name="email"
                placeholder="Digite seu e-mail"
                required>

            <input
                type="password"
                name="senha"
                placeholder="Digite sua senha"
                required>

            <a href="cadastro.php">
                Não possui cadastro?
            </a>

            <button type="submit">
                Entrar
            </button>

        </form>
    </div>

</body>
</html>