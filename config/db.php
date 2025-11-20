<?php

// Используем переменные окружения для Docker, иначе значения по умолчанию
$dbHost = getenv('DB_HOST') ?: 'localhost';
$dbName = getenv('DB_NAME') ?: 'library';
$dbUser = getenv('DB_USER') ?: 'root';
$dbPassword = getenv('DB_PASSWORD') ?: 'Nurbek@123!';

return [
    'class' => 'yii\db\Connection',
    'dsn' => "mysql:host={$dbHost};dbname={$dbName}",
    'username' => $dbUser,
    'password' => $dbPassword,
    'charset' => 'utf8',
];

