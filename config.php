<?php
$host = 'sql203.infinityfree.com';
$db   = 'if0_43679152_leaderboard';
$user = 'if0_43679152';
$pass = 'PFVHRFkf51sQWoD';

$dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    die("Ошибка подключения к базе данных");
}
?>