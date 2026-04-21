<?php
require_once __DIR__ . '/helpers/utils.php';

try {

    $db_host = $_ENV['DB_HOST'] ?? throw new PDOException("O host do banco não está definido!");
    $db_user = $_ENV['DB_USER'] ?? throw new PDOException("O usuario do banco de dados não foi especificado!");
    $db_pass = $_ENV['DB_PASS'] ?? throw new PDOException("A senha do banco de dados não foi especificada!");

    $configuracoesDaConexaoPDO = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4",
        PDO::ATTR_PERSISTENT         => false,
        PDO::ATTR_STRINGIFY_FETCHES  => false
    ];

    $pdo = new PDO(
        "mysql:host={$db_host};dbname='';charset=utf8mb4",
        $db_user,
        $db_pass,
        $configuracoesDaConexaoPDO
    );
} catch (PDOException $e) {

    escreverLog('ERROR', $e->getMessage());
}
