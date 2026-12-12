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
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
    <style>
        :root {
            /* Сделали цвета более насыщенными и контрастными */
            --bg-dark: #1a110b;
            --wood: #a0522d; /* Более насыщенный, теплый цвет дерева */
            --wood-light: #d2691e;
            --stone: #2c2c2c; /* Более темная подложка для контраста */
            --stone-light: #4a4a4a;
            --gold: #ffcc00; /* Яркое, сочное золото */
            --text-main: #ffffff;
        }
        body {
            font-family: 'Press Start 2P', cursive;
            background-color: var(--bg-dark);
            /* Убрали затемнение, оставили только картинку */
            background-image: url('61c00ebe-4219-486c-a5c6-028bf988c608.png');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: var(--text-main);
            margin: 0;
            padding: 40px 20px;
            display: flex;
            justify-content: center;
            image-rendering: pixelated;
        }
        .container {
            width: 100%;
            max-width: 1000px;
        }
        .header {
            text-align: center;
            margin-bottom: 40px;
            background: var(--wood);
            border: 4px solid var(--wood-light);
            border-bottom-width: 10px;
            border-right-width: 10px;
            padding: 20px;
            box-shadow: inset -4px -4px 0px rgba(0,0,0,0.5), inset 4px 4px 0px rgba(255,255,255,0.3);
            /* Добавили свечение заголовку */
            text-shadow: 2px 2px 0 #000;
        }
        .header h1 {
            font-size: 1.8rem;
            margin: 0;
            color: var(--gold);
        }
        .header p {
            color: #fff;
            font-size: 0.8rem;
            margin-top: 15px;
        }
        .leaderboard-card {
            background: var(--stone);
            border: 4px solid var(--stone-light);
            border-bottom-width: 10px;
            border-right-width: 10px;
            padding: 20px;
            box-shadow: inset -4px -4px 0px rgba(0,0,0,0.8), inset 4px 4px 0px rgba(255,255,255,0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            text-align: left;
            padding: 15px 10px;
            color: var(--gold); /* Заголовки таблицы теперь золотые */
            font-size: 0.8rem;
            border-bottom: 4px solid var(--stone-light);
        }
        td {
            padding: 15px 10px;
            border-bottom: 2px dashed #555;
            font-size: 0.9rem;
        }
        tr:last-child td {
            border-bottom: none;
        }
        tr {
            transition: background 0.1s;
        }
        tr:hover {
            background: rgba(255, 204, 0, 0.1); /* При наведении строки подсвечиваются золотым */
        }
        .rank {
            font-size: 1.2rem;
            width: 60px;
        }
        .rank-1 { color: var(--gold); text-shadow: 2px 2px 0 #000; }
        .rank-2 { color: #e0e0e0; text-shadow: 2px 2px 0 #000; }
        .rank-3 { color: #e67e22; text-shadow: 2px 2px 0 #000; }
        
        .player-name {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .avatar {
            width: 48px;
            height: 48px;
            background: var(--wood);
            border: 3px solid var(--wood-light);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--gold);
            box-shadow: inset -2px -2px 0 rgba(0,0,0,0.4);
        }
        .score {
            color: var(--gold);
            font-size: 1.1rem;
        }
        .btn-details {
            display: inline-block;
            padding: 10px 15px;
            background: var(--wood);
            color: #fff; /* Текст на кнопке теперь белый */
            text-decoration: none;
            border: 2px solid var(--wood-light);
            border-bottom-width: 6px;
            border-right-width: 6px;
            font-size: 0.7rem;
            transition: all 0.1s;
        }
        .btn-details:hover {
            background: var(--wood-light);
            color: var(--gold);
            transform: translate(2px, 2px);
            border-bottom-width: 4px;
            border-right-width: 4px;
        }
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #ccc;
            font-size: 0.9rem;
            line-height: 2;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🏆 ЗАЛ СЛАВЫ 🏆</h1>
            <p>Величайшие воины королевства</p>
        </div>

        <div class="leaderboard-card">
            <?php if (count($leaders) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Место</th>
                        <th>Герой</th>
                        <th>Слава (Очки)</th>
                        <th>Дата</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php $rank = 1; foreach ($leaders as $row): ?>
                    <tr>
                        <td class="rank <?= $rank <= 3 ? 'rank-'.$rank : '' ?>">
                            <?php 
                                if ($rank == 1) echo 'I';
                                elseif ($rank == 2) echo 'II';
                                elseif ($rank == 3) echo 'III';
                                else echo '#' . $rank; 
                            ?>
                        </td>
                        <td>
                            <div class="player-name">
                                <div class="avatar"><?= strtoupper(substr($row['player_name'], 0, 1)) ?></div>
                                <?= htmlspecialchars($row['player_name']) ?>
                            </div>
                        </td>
                        <td class="score"><?= number_format($row['score'], 0, '', ' ') ?></td>
                        <td style="color: #aaa; font-size: 0.7rem;">
                            <?= date('d.m.Y', strtotime($row['created_at'])) ?>
                        </td>
                        <td>
                            <a href="player.php?id=<?= $row['id'] ?>" class="btn-details">Свиток</a>
                        </td>
                    </tr>
                    <?php $rank++; endforeach; ?>
                </tbody>
            </table>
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