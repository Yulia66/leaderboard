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
            --card-bg: #14141e;
            --gold: #ffcc00;
            --silver: #c0c0c0;
            --bronze: #cd7f32;
            --accent: #7b2cbf;
            --text-main: #ffffff;
            --text-muted: #8b8b9e;
        }
        body {
            font-family: 'Montserrat', sans-serif;
            background-color: #0a0a0f;
            background-image: url('61c00ebe-4219-486c-a5c6-028bf988c608.png');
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
            max-width: 850px;
        }
        .header {
            text-align: center;
            margin-bottom: 50px;
            text-shadow: 0 4px 15px rgba(0,0,0,0.9);
        }
        .header h1 {
            font-family: 'Press Start 2P', cursive;
            font-size: 2.2rem;
            margin: 0;
            color: var(--gold);
            text-shadow: 3px 3px 0 #000, 0 0 20px rgba(255, 204, 0, 0.6);
        }
        .header p {
            color: #fff;
            font-size: 1rem;
            margin-top: 15px;
            letter-spacing: 2px;
            text-transform: uppercase;
            font-weight: 700;
        }
        
        .leaderboard-list {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        /* Стиль обычной карточки */
        .player-card {
            display: flex;
            align-items: center;
            background: var(--card-bg); 
            border-radius: 16px;
            padding: 15px 25px;
            position: relative;
            overflow: hidden;
            border: 2px solid rgba(255,255,255,0.1);
            box-shadow: 0 10px 30px rgba(0,0,0,0.8); 
            transition: transform 0.2s, box-shadow 0.2s;
        }
        
        /* Огромный номер/медаль на фоне */
        .rank-number {
            font-family: 'Montserrat', sans-serif;
            font-size: 4rem;
            font-weight: 900;
            font-style: italic;
            color: rgba(255, 255, 255, 0.05);
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            z-index: 0;
            pointer-events: none;
        }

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
            box-shadow: inset 0 0 10px rgba(0,0,0,0.5);
        }
        
        .name-container {
            display: flex;
            flex-direction: column;
        }
        .player-name {
            font-size: 1.2rem;
            font-weight: 900;
            letter-spacing: 1px;
        }
        .player-date {
            font-size: 0.8rem;
            color: var(--text-muted);
            margin-top: 5px;
            font-weight: 700;
        }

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
            font-weight: 700;
        }
        .score-value {
            font-size: 1.6rem;
            font-weight: 900;
            color: var(--gold);
            text-shadow: 0 2px 10px rgba(255, 204, 0, 0.4);
        }
        
        .btn-details {
            background: #2a2a35;
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 700;
            border: 2px solid #3f3f4e;
            transition: all 0.2s;
        }
        .btn-details:hover {
            background: var(--accent);
            border-color: #9d4edd;
            box-shadow: 0 0 15px rgba(123, 44, 191, 0.6);
        }

        /* =========================================
           СТИЛИ ДЛЯ ТОП-3 ПОБЕДИТЕЛЕЙ (ЧТОБЫ БРОСАЛИСЬ В ГЛАЗА)
           ========================================= */

        /* Общие настройки для всех трех мест */
        .player-card.rank-1, .player-card.rank-2, .player-card.rank-3 {
            transform: scale(1.02); /* Чуть больше остальных */
            z-index: 2;
        }
        
        /* 1 МЕСТО - ЗОЛОТО */
        .player-card.rank-1 {
            border: 3px solid var(--gold);
            background: linear-gradient(90deg, rgba(255, 204, 0, 0.2) 0%, var(--card-bg) 50%);
            box-shadow: 0 0 30px rgba(255, 204, 0, 0.4), 0 10px 30px rgba(0,0,0,0.8);
        }
        .player-card.rank-1 .rank-number { 
            font-size: 6rem; 
            color: var(--gold); 
            opacity: 0.3; 
            font-style: normal; 
        }
        .player-card.rank-1 .avatar {
            background: linear-gradient(135deg, #ffcc00, #ff8800);
            color: #000;
            box-shadow: 0 0 20px rgba(255, 204, 0, 0.6);
            transform: scale(1.1);
        }
        .player-card.rank-1 .player-name { font-size: 1.4rem; color: var(--gold); }
        .player-card.rank-1 .score-value { font-size: 1.8rem; color: #fff; text-shadow: 0 0 15px var(--gold); }

        /* 2 МЕСТО - СЕРЕБРО */
        .player-card.rank-2 {
            border: 3px solid var(--silver);
            background: linear-gradient(90deg, rgba(192, 192, 192, 0.15) 0%, var(--card-bg) 50%);
            box-shadow: 0 0 20px rgba(192, 192, 192, 0.3), 0 10px 30px rgba(0,0,0,0.8);
        }
        .player-card.rank-2 .rank-number { 
            font-size: 6rem; 
            color: var(--silver); 
            opacity: 0.3; 
            font-style: normal; 
        }
        .player-card.rank-2 .avatar {
            background: linear-gradient(135deg, #e0e0e0, #9e9e9e);
            color: #000;
            box-shadow: 0 0 15px rgba(192, 192, 192, 0.5);
            transform: scale(1.05);
        }
        .player-card.rank-2 .player-name { color: var(--silver); }

        /* 3 МЕСТО - БРОНЗА */
        .player-card.rank-3 {
            border: 3px solid var(--bronze);
            background: linear-gradient(90deg, rgba(205, 127, 50, 0.15) 0%, var(--card-bg) 50%);
            box-shadow: 0 0 20px rgba(205, 127, 50, 0.3), 0 10px 30px rgba(0,0,0,0.8);
        }
        .player-card.rank-3 .rank-number { 
            font-size: 6rem; 
            color: var(--bronze); 
            opacity: 0.3; 
            font-style: normal; 
        }
        .player-card.rank-3 .avatar {
            background: linear-gradient(135deg, #e67e22, #a04000);
            color: #000;
            box-shadow: 0 0 15px rgba(205, 127, 50, 0.5);
            transform: scale(1.05);
        }
        .player-card.rank-3 .player-name { color: var(--bronze); }

        /* Адаптив */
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
                    <?php 
                        // Определяем, какую медаль или номер показать на фоне
                        $rank_display = '#' . $rank;
                        if ($rank == 1) $rank_display = '🥇';
                        elseif ($rank == 2) $rank_display = '🥈';
                        elseif ($rank == 3) $rank_display = '🥉';
                    ?>
                    <div class="player-card <?= $rank <= 3 ? 'rank-'.$rank : '' ?>">
                        
                        <div class="rank-number"><?= $rank_display ?></div>
                        
                        <div class="player-info">
                            <div class="avatar"><?= strtoupper(substr($row['player_name'], 0, 1)) ?></div>
                            <div class="name-container">
                                <div class="player-name"><?= htmlspecialchars($row['player_name']) ?></div>
                                <div class="player-date"><?= date('d.m.Y', strtotime($row['created_at'])) ?></div>
                            </div>
                        </div>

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

    <script>
        setInterval(function() {
            window.location.reload();
        }, 10000); 
    </script>
</body>
</html>
