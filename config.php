<?php

define('DB_HOST', 'localhost');
define('DB_USER', 'app_user');
define('DB_PASS', 'app_password');
define('DB_NAME', 'task_manager');

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("SET NAMES utf8mb4");
} catch (PDOException $e) {
    die("Ошибка подключения к БД: " . $e->getMessage());
}
?>