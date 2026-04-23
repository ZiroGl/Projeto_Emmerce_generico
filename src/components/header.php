<?php
require_once __DIR__ . "../helpers/auth.php";
var_dump(APP_NAME);
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>

<body>
    <header>
        <a href="/">Home</a>
        <a href="/sobre">Sobre</a>
        <a href="/contato">Contato</a>
        <a href="/produtos">Produtos</a>
        <?php if (verficarSessaoInciada()): ?>
            <a href="/perfil">Perfil</a>
            <a href="/logout">Sair</a>
        <?php endif; ?>
    </header>
</body>

</html>