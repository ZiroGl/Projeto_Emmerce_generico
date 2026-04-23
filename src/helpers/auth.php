<?php

function verficarSessaoIniciada(): bool
{
    return !empty($_SESSION['usuario_id']);
}

function VerficarLoginInativo(): void
{
    if (empty($_SESSION['usuario_id'])) {
        header('Location: /login');
        exit;
    }
}

function executarLoginDoUsuario(array $usuario): void
{
    session_regenerate_id(true);
    $_SESSION['usuario_id'] = $usuario['id'];
    $_SESSION['usuario_nome'] = $usuario['name'];
}

function logout(): void
{
    session_destroy();
    header('Location: /login');
    exit;
}
