<?php
require 'config.php';

$stmt = $pdo->query("SELECT id, player_name, score, created_at FROM leaderboard ORDER BY score DESC LIMIT 50");
$leaders = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Таверна Героев | Таблица Лидеров</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&family=Press+Start+2P&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-dark: #0a0a0f;
            --card-bg: rgba(30, 30, 45, 0.7);
            --gold: #ffcc00;
            --silver: #c0c0c0;
            --bronze: #cd7f32;
            --accent: #7b2cbf;
            --text-main: #ffffff;
            --text-muted: #8b8b9e;
        }
        body {
            font-family: 'Montserrat', sans-serif; /* Современный шрифт для данных */
            background-color: var(--bg-dark);
            /* Фон (если картинка не загрузилась, будет темный градиент) */
            background-image: linear-gradient(rgba(10, 10, 15, 0.8), rgba(10, 10, 15, 0.95)), url('61c00ebe-4219-486c-a5c6-028bf988c608.png');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: var(--text-main);
            margin: 0;
            padding: 40px 20px;
            display: flex;
            justify-content: center;
        }
        .container {
            width: 100%;
            max-width: 800px;
        }
        .header {
            text-align: center;
            margin-bottom: 50px;
        }
        .header h1 {
            font-family: 'Press Start 2P', cursive; /* Оставили пиксельный шрифт для заголовка */
            font-size: 2rem;
            margin: 0;
            color: var(--gold);
            text-shadow: 0 0 20px rgba(255, 204, 0, 0.5);
        }
        .header p {
            color: var(--text-muted);
            font-size: 1rem;
            margin-top: 15px;
            letter-spacing: 2px;
            text-transform: uppercase;
        }
        
        /* Контейнер для списка карточек */
        .leaderboard-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        /* Стиль карточки игрока */
        .player-card {
            display: flex;
            align-items: center;
            background: var(--card-bg);
            border-radius: 16px;
            padding: 15px 25px;
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(255,255,255,0.05);
            backdrop-filter: blur(10px); /* Эффект стекла */
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .player-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.5);
        }

        /* Цветовые акценты для топ-3 */
        .player-card.rank-1 {
            border-color: var(--gold);
            box-shadow: 0 0 20px rgba(255, 204, 0, 0.2);
            background: linear-gradient(90deg, rgba(255, 204, 0, 0.1) 0%, var(--card-bg) 50%);
        }
        .player-card.rank-2 {
            border-color: var(--silver);
            background: linear-gradient(90deg, rgba(192, 192, 192, 0.1) 0%, var(--card-bg) 50%);
        }
        .player-card.rank-3 {
            border-color: var(--bronze);
            background: linear-gradient(90deg, rgba(205, 127, 50, 0.1) 0%, var(--card-bg) 50%);
        }

        /* Огромный номер по центру */
        .rank-number {
            font-family: 'Montserrat', sans-serif;
            font-size: 3rem;
            font-weight: 900;
            font-style: italic;
            color: rgba(255, 255, 255, 0.1); /* Полупрозрачный фон для номера */
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            z-index: 0;
            pointer-events: none;
        }
        .player-card.rank-1 .rank-number { color: rgba(255, 204, 0, 0.2); }
        .player-card.rank-2 .rank-number { color: rgba(192, 192, 192, 0.2); }
        .player-card.rank-3 .rank-number { color: rgba(205, 127, 50, 0.2); }

        /* Левая часть (Аватар + Имя) */
        .player-info {
            display: flex;
            align-items: center;
            gap: 20px;
            z-index: 1;
            flex: 1;
        }
        .avatar {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            background: linear-gradient(135deg, #7b2cbf, #3a0ca3);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            font-weight: 900;
            color: white;
            box-shadow: 0 4px 15px rgba(123, 44, 191, 0.4);
        }
        .player-card.rank-1 .avatar {
            background: linear-gradient(135deg, #ffcc00, #ff8800);
            box-shadow: 0 4px 15px rgba(255, 204, 0, 0.4);
            color: #000;
        }
        
        .name-container {
            display: flex;
            flex-direction: column;
        }
        .player-name {
            font-size: 1.2rem;
            font-weight: 700;
            letter-spacing: 1px;
        }
        .player-date {
            font-size: 0.8rem;
            color: var(--text-muted);
            margin-top: 5px;
        }

        /* Правая часть (Очки и кнопка) */
        .player-stats {
            display: flex;
            align-items: center;
            gap: 30px;
            z-index: 1;
        }
        .score-container {
            text-align: right;
        }
        .score-label {
            font-size: 0.7rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .score-value {
            font-size: 1.5rem;
            font-weight: 900;
            color: var(--gold);
            text-shadow: 0 0 10px rgba(255, 204, 0, 0.3);
        }
        
        .btn-details {
            background: rgba(255,255,255,0.05);
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 700;
            border: 1px solid rgba(255,255,255,0.1);
            transition: all 0.2s;
        }
        .btn-details:hover {
            background: var(--accent);
            border-color: var(--accent);
            box-shadow: 0 0 15px rgba(123, 44, 191, 0.5);
        }

        .empty-state {
            text-align: center;
            padding: 60px;
            background: var(--card-bg);
            border-radius: 16px;
            color: var(--text-muted);
            font-size: 1.2rem;
        }

        /* Адаптив под телефоны */
        @media (max-width: 600px) {
            .player-card { flex-direction: column; text-align: center; padding: 20px; }
            .player-info { flex-direction: column; margin-bottom: 15px; }
            .player-stats { flex-direction: column; gap: 15px; width: 100%; }
            .score-container { text-align: center; }
            .btn-details { width: 100%; display: block; box-sizing: border-box; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🏆 ЗАЛ СЛАВЫ 🏆</h1>
            <p>Величайшие воины королевства</p>
        </div>

        <div class="leaderboard-list">
            <?php if (count($leaders) > 0): ?>
                <?php $rank = 1; foreach ($leaders as $row): ?>
                    <!-- Карточка игрока -->
                    <div class="player-card <?= $rank <= 3 ? 'rank-'.$rank : '' ?>">
                        
                        <!-- Огромный номер на фоне -->
                        <div class="rank-number">#<?= $rank ?></div>
                        
                        <!-- Левая часть: Аватар и Имя -->
                        <div class="player-info">
                            <div class="avatar"><?= strtoupper(substr($row['player_name'], 0, 1)) ?></div>
                            <div class="name-container">
                                <div class="player-name"><?= htmlspecialchars($row['player_name']) ?></div>
                                <div class="player-date"><?= date('d.m.Y', strtotime($row['created_at'])) ?></div>
                            </div>
                        </div>

                        <!-- Правая часть: Очки и Кнопка -->
                        <div class="player-stats">
                            <div class="score-container">
                                <div class="score-label">Слава</div>
                                <div class="score-value"><?= number_format($row['score'], 0, '', ' ') ?></div>
                            </div>
                            <a href="player.php?id=<?= $row['id'] ?>" class="btn-details">Профиль</a>
                        </div>
                    </div>
                <?php $rank++; endforeach; ?>
            <?php else: ?>
                <div class="empty-state">
                    <p>Свитки пусты...</p>
                    <p>Станьте первым героем!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Автообновление каждые 10 секунд -->
    <script>
        setInterval(function() {
            window.location.reload();
        }, 10000); 
    </script>
</body>
</html>
