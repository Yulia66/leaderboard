<?php
require 'config.php';

try {
    $sql = "CREATE TABLE IF NOT EXISTS leaderboard (
        id INT AUTO_INCREMENT PRIMARY KEY,
        player_name VARCHAR(50) NOT NULL,
        score INT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $pdo->exec($sql);
    echo "УСПЕХ! Таблица leaderboard успешно создана.";
} catch (\PDOException $e) {
    echo "ОШИБКА: " . $e->getMessage();
}
?>
