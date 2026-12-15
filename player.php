<?php
require 'config.php';

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM leaderboard WHERE id = ?");
$stmt->execute([$id]);
$player = $stmt->fetch();

if (!$player) {
    die("<h1 style='color:white; text-align:center; font-family:sans-serif; margin-top:50px;'>Рекорд не найден</h1>");
}

// Определяем место игрока в общем рейтинге
$rankStmt = $pdo->prepare("SELECT COUNT(*) FROM leaderboard WHERE score > ?");
$rankStmt->execute([$player['score']]);
$rank = $rankStmt->fetchColumn() + 1;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Профиль: <?= htmlspecialchars($player['player_name']) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&family=Press+Start+2P&display=swap" rel="stylesheet">
    <style>
        :root {
            --card-bg: #14141e;
            --card-bg-gold: #2a220a;
            --card-bg-silver: #1a1a1f;
            --card-bg-bronze: #22150c;
            --gold: #ffcc00;
            --silver: #e0e0e0;
            --bronze: #e67e22;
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
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .profile-wrapper {
            width: 100%;
            max-width: 600px;
        }
        .profile-card {
            background: var(--card-bg);
            border-radius: 20px;
            padding: 40px;
            position: relative;
            overflow: hidden;
            border: 2px solid #333;
            box-shadow: 0 20px 50px rgba(0,0,0,0.9);
            text-align: center;
        }
        /* Цветовые акценты для топ-3 */
        .profile-card.rank-1 {
            border: 3px solid var(--gold);
            background: var(--card-bg-gold);
            box-shadow: 0 0 40px rgba(255, 204, 0, 0.3), 0 20px 50px rgba(0,0,0,0.9);
        }
        .profile-card.rank-2 {
            border: 3px solid var(--silver);
            background: var(--card-bg-silver);
            box-shadow: 0 0 30px rgba(192, 192, 192, 0.2), 0 20px 50px rgba(0,0,0,0.9);
        }
        .profile-card.rank-3 {
            border: 3px solid var(--bronze);
            background: var(--card-bg-bronze);
            box-shadow: 0 0 30px rgba(205, 127, 50, 0.2), 0 20px 50px rgba(0,0,0,0.9);
        }

        .rank-bg {
            font-family: 'Montserrat', sans-serif;
            font-size: 8rem;
            font-weight: 900;
            font-style: italic;
            color: rgba(255, 255, 255, 0.04);
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            z-index: 0;
            pointer-events: none;
        }
        .profile-card.rank-1 .rank-bg { color: rgba(255, 204, 0, 0.1); }
        .profile-card.rank-2 .rank-bg { color: rgba(192, 192, 192, 0.1); }
        .profile-card.rank-3 .rank-bg { color: rgba(205, 127, 50, 0.1); }

        .avatar-large {
            width: 120px;
            height: 120px;
            border-radius: 20px;
            background: #2a2a35;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
            font-weight: 900;
            color: #fff;
            margin: 0 auto 20px;
            position: relative;
            z-index: 1;
            border: 3px solid #444;
        }
        .profile-card.rank-1 .avatar-large { background: var(--gold); color: #000; border-color: #fff; }
        .profile-card.rank-2 .avatar-large { background: var(--silver); color: #000; border-color: #fff; }
        .profile-card.rank-3 .avatar-large { background: var(--bronze); color: #000; border-color: #fff; }

        h1 {
            margin: 0 0 5px;
            font-size: 2rem;
            font-weight: 900;
            position: relative;
            z-index: 1;
        }
        .profile-card.rank-1 h1 { color: var(--gold); }
        .profile-card.rank-2 h1 { color: var(--silver); }
        .profile-card.rank-3 h1 { color: var(--bronze); }

        .rank-badge {
            display: inline-block;
            background: rgba(255,255,255,0.08);
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 30px;
            position: relative;
            z-index: 1;
            color: #ccc;
            border: 1px solid rgba(255,255,255,0.1);
        }
        .profile-card.rank-1 .rank-badge { color: var(--gold); border-color: rgba(255, 204, 0, 0.3); }
        .profile-card.rank-2 .rank-badge { color: var(--silver); border-color: rgba(192, 192, 192, 0.3); }
        .profile-card.rank-3 .rank-badge { color: var(--bronze); border-color: rgba(205, 127, 50, 0.3); }

        .stats-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 30px;
            position: relative;
            z-index: 1;
        }
        .stat-box {
            background: rgba(0, 0, 0, 0.3);
            padding: 20px;
            border-radius: 12px;
            border: 1px solid rgba(255,255,255,0.05);
        }
        .stat-label {
            font-size: 0.75rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
            font-weight: 700;
        }
        .stat-value {
            font-size: 1.6rem;
            font-weight: 900;
            color: var(--gold);
        }
        .btn-back {
            display: inline-block;
            width: 100%;
            padding: 15px;
            background: #2a2a35;
            color: white;
            text-decoration: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 700;
            border: 2px solid #444;
            box-sizing: border-box;
            transition: all 0.2s;
            position: relative;
            z-index: 1;
        }
        .btn-back:hover {
            background: var(--accent);
            border-color: #9d4edd;
        }
        @media (max-width: 500px) {
            .stats-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="profile-wrapper">
        <div class="profile-card <?= $rank <= 3 ? 'rank-'.$rank : '' ?>">
            
            <div class="rank-bg">
                <?php 
                    if ($rank == 1) echo '🥇';
                    elseif ($rank == 2) echo '🥈';
                    elseif ($rank == 3) echo '🥉';
                    else echo '#'.$rank;
                ?>
            </div>

            <div class="avatar-large">
                <?= strtoupper(substr($player['player_name'], 0, 1)) ?>
            </div>
            
            <h1><?= htmlspecialchars($player['player_name']) ?></h1>
            <div class="rank-badge">
                <?php 
                    if ($rank == 1) echo 'ГЕРОЙ КОРОЛЕВСТВА';
                    elseif ($rank == 2) echo 'ЛЕГЕНДА АРЕНЫ';
                    elseif ($rank == 3) echo 'МАСТЕР БИТВ';
                    else echo 'ВОИН №' . $rank;
                ?>
            </div>
            
            <div class="stats-grid">
                <div class="stat-box">
                    <div class="stat-label">Слава</div>
                    <div class="stat-value"><?= number_format($player['score'], 0, '', ' ') ?></div>
                </div>
                <div class="stat-box">
                    <div class="stat-label">Дата подвига</div>
                    <div class="stat-value" style="font-size: 1.1rem; padding-top: 5px;">
                        <?= date('d.m.Y', strtotime($player['created_at'])) ?>
                    </div>
                </div>
            </div>
            
            <a href="index.php" class="btn-back">← Вернуться к таблице</a>
        </div>
    </div>
</body>
</html>
