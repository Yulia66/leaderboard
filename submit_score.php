<?php
require 'config.php';

$name = $_POST['name'] ?? '';
$score = $_POST['score'] ?? 0;

if (empty($name) || !is_numeric($score)) {
    http_response_code(400);
    echo "Invalid data";
    exit;
}

$stmt = $pdo->prepare("INSERT INTO leaderboard (player_name, score) VALUES (?, ?)");
$stmt->execute([$name, (int)$score]);

echo "Success";
?>