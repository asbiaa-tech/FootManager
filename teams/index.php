<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';
$teams = $pdo->query('SELECT t.*, COUNT(p.id) AS player_count FROM teams t LEFT JOIN players p ON p.team_id=t.id GROUP BY t.id ORDER BY t.name')->fetchAll();
$pageTitle = 'Teams'; $navPrefix = '../'; $assetPrefix = '../';
require __DIR__ . '/../includes/header.php';
?>
<p class="eyebrow">CLUBS</p><h1>Teams</h1><div class="stats">
<?php foreach ($teams as $team): ?><article class="stat"><h2><?= e($team['name']) ?></h2><p><?= e($team['city']) ?> · Coach: <?= e($team['coach']) ?></p><strong><?= (int)$team['player_count'] ?> players</strong></article><?php endforeach; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
