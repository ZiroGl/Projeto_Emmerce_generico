<?php

use Dotenv\Dotenv;

require_once __DIR__ . '/../../vendor/autoload.php';

$env = Dotenv::createImmutable(__DIR__ . '/../../');
$env->load();

define('APP_NAME', $_ENV['APP__NAME'] ?? 'Ecommerce');
define('BASE_URL', $_EBV['APP_URL'] ?? 'http://localhost');

require_once __DIR__ . '/database.php';
require_once __DIR__ . '/../helpers/utils.php';
require_once __DIR__ . '/../helpers/auth.php';
