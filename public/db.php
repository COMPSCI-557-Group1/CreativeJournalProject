<?php

$host = 'sql211.infinityfree.com';
$database = 'if0_43339344_project';
$username = 'if0_43339344';
$password = 'wMEgTFO8pd';

$uploadDirectory = __DIR__ . '/uploads';

$pdo = new PDO(
    "mysql:host=$host;port=3306;dbname=$database;charset=utf8mb4",
    $username,
    $password,
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);
