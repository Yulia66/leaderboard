<?php
require 'config.php';
$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM leaderboard WHERE id = ?");
$stmt->execute([$id]);
$player = $stmt->fetch();

if (!$player) {
    die("<h1 style='color:white; text-align:center; font-family:sans-serif; margin-top:50px;'>Свиток утерян...</h1>");
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Свиток: <?= htmlspecialchars($player['player_name']) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-dark: #1a110b;
            --wood: #a0522d; 
            --wood-light: #d2691e;
            --parchment: #f4d03f; /* Сделали пергамент более желтым и насыщенным */
            --parchment-dark: #d4ac0d;
            --ink: #1a110b; /* Темный текст на пергаменте */
            --gold: #ffcc00;
        }
        body {
            font-family: 'Press Start 2P', cursive;
            background-color: var(--bg-dark);
            /* Убрали затемнение */
            background-image: url('61c00ebe-4219-486c-a5c6-028bf988c608.png');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            image-rendering: pixelated;
        }
        .scroll-card {
            background-color: var(--parchment);
            /* Убрал мелкий паттерн, чтобы цвет был чистым и сочным */
            border: 6px solid var(--wood);
            padding: 40px;
            width: 100%;
            max-width: 500px;
            text-align: center;
            color: var(--ink);
            box-shadow: 10px 10px 0 rgba(0,0,0,0.6);
            position: relative;
        }
        .scroll-card::before, .scroll-card::after {
            content: '';
            position: absolute;
            width: 12px;
            height: 12px;
            background: #333;
            border-radius: 50%;
            top: 10px;
        }
        .scroll-card::before { left: 10px; }
        .scroll-card::after { right: 10px; }

        .avatar-large {
            width: 100px;
            height: 100px;
            background: var(--wood);
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: var(--gold);
            border: 4px solid var(--wood-light);
            box-shadow: inset -4px -4px 0 rgba(0,0,0,0.3);
        }
        h1 {
            margin: 0 0 10px;
            font-size: 1.5rem;
            text-transform: uppercase;
            text-shadow: 1px 1px 0 rgba(255,255,255,0.4);
        }
        .title-badge {
            display: inline-block;
            background: var(--wood);
            color: var(--gold);
            padding: 8px 12px;
            font-size: 0.7rem;
            margin-bottom: 30px;
            border: 2px solid var(--wood-light);
        }
        .stats-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 30px;
        }
        .stat-box {
            background: rgba(0, 0, 0, 0.1); /* Чуть темнее внутри */
            padding: 15px;
            border: 2px dashed var(--parchment-dark);
        }
        .stat-label {
            font-size: 0.6rem;
            color: #5c3a21;
            margin-bottom: 10px;
            text-transform: uppercase;
        }
        .stat-value {
            font-size: 1.2rem;
            color: var(--ink);
            font-weight: bold;
        }
        .btn-back {
            display: inline-block;
            width: 100%;
            padding: 15px;
            background: var(--wood);
            color: #fff; /* Белый текст */
            text-decoration: none;
            font-size: 0.8rem;
            border: 3px solid var(--wood-light);
            border-bottom-width: 8px;
            border-right-width: 8px;
            box-sizing: border-box;
            transition: all 0.1s;
        }
        .btn-back:hover {
            background: var(--wood-light);
            color: var(--gold);
            transform: translate(2px, 2px);
            border-bottom-width: 6px;
            border-right-width: 6px;
        }
    </style>
</head>
<body>
    <div class="scroll-card">
        <div class="avatar-large">
            <?= strtoupper(substr($player['player_name'], 0, 1)) ?>
        </div>
        
        <h1><?= htmlspecialchars($player['player_name']) ?></h1>
        <div class="title-badge">Герой Королевства</div>
        
        <div class="stats-grid">
            <div class="stat-box">
                <div class="stat-label">Слава</div>
                <div class="stat-value"><?= number_format($player['score'], 0, '', ' ') ?></div>
            </div>
            <div class="stat-box">
                <div class="stat-label">Дата подвига</div>
                <div class="stat-value" style="font-size: 0.9rem; padding-top: 3px;">
                    <?= date('d.m.Y', strtotime($player['created_at'])) ?>
                </div>
            </div>
        </div>
        
        <a href="index.php" class="btn-back">← Назад в Таверну</a>
    </div>
</body>
</html>