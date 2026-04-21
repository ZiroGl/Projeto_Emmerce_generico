<?php

function verficarSessaoInciada()
{
    return !empty($_SESSION['usuario_id']);
}

function VerficarLoginInativo()
{
    if (!verficarSessaoInciada()) {
        header('Location: /login');
        exit;
    }
}

function executarLoginDoUsuario(array $usuario)
{
    session_regenerate_id(true);
    $_SESSION['usuario_id'] = $usuario['id'];
    $_SESSION['usuario_nome'] = $usuario['name'];
}

function logout()
{
    session_destroy();
    header('Location: /login');
    exit;
}
