<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';
require_login();
$stmt = $pdo->query('SELECT p.*, t.name AS team_name FROM players p JOIN teams t ON p.team_id = t.id ORDER BY p.id DESC');
$players = $stmt->fetchAll();
$pageTitle = 'Players';
$navPrefix = '../';
$assetPrefix = '../';
require __DIR__ . '/../includes/header.php';
?>
<div class="page-heading"><div><p class="eyebrow">SQUAD</p><h1>Players</h1></div><a class="button" href="create.php">+ Add player</a></div>
<div class="panel table-wrap"><table><thead><tr><th>Name</th><th>Age</th><th>Position</th><th>Number</th><th>Team</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($players as $p): ?>
<tr><td><?= e($p['name']) ?></td><td><?= (int)$p['age'] ?></td><td><?= e($p['position']) ?></td><td><?= (int)$p['number'] ?></td><td><?= e($p['team_name']) ?></td><td class="actions"><a href="edit.php?id=<?= (int)$p['id'] ?>">Edit</a>
<form class="inline" method="post" action="delete.php" onsubmit="return confirm('Delete this player?');"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button class="link danger" type="submit">Delete</button></form></td></tr>
<?php endforeach; ?>
<?php if (!$players): ?><tr><td colspan="6">No players yet.</td></tr><?php endif; ?>
</tbody></table></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
