<?php

session_start();

function isLogged(): bool {
    return isset($_SESSION['user']);
}

function requireLogin() {
    if (!isLogged()) {
        header("Location: /views/auth/login.php");
        exit;
    }
}