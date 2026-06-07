<?php
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../models/Usuario.php";
require_once __DIR__ . "/../helpers/csrf.php";

class AuthController {

    private Usuario $model;

    public function __construct() {

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $db = (new Database())->getConnection();
        $this->model = new Usuario($db);
    }

    public function login($email, $senha, $token) {

        if (!validateToken($token)) {
            die("CSRF inválido");
        }

        $user = $this->model->login($email, $senha);

        if ($user) {

            $_SESSION['user'] = $user;

            $_SESSION['usuario_id'] = $user['id'];
            $_SESSION['nome'] = $user['nome'];
            $_SESSION['tipo'] = $user['tipo'];

            setcookie(
                "last_login",
                date("Y-m-d H:i:s"),
                time() + 3600
            );

            header("Location: /projeto_academia/public/dashboard.php");
            exit;

        } else {

            echo "Email ou senha inválidos.";
        }
    }

    public function logout() {

        session_start();
        session_destroy();

        header("Location: /public/index.php");
        exit;
    }
}
?>
