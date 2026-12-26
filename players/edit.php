<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';
require_admin();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stmt = $pdo->prepare('SELECT * FROM players WHERE id = ?'); $stmt->execute([$id]);
$player = $stmt->fetch();
if (!$player) { http_response_code(404); exit('Player not found.'); }
$teams = $pdo->query('SELECT id, name FROM teams ORDER BY name')->fetchAll();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['name'] ?? ''); $age = filter_input(INPUT_POST, 'age', FILTER_VALIDATE_INT);
    $position = trim($_POST['position'] ?? ''); $number = filter_input(INPUT_POST, 'number', FILTER_VALIDATE_INT);
    $teamId = filter_input(INPUT_POST, 'team_id', FILTER_VALIDATE_INT);
    if ($name === '' || !$age || $age < 15 || $age > 60 || $position === '' || !$number || $number > 99 || !$teamId) {
        $error = 'Please complete all fields with valid values.';
    } else {
        $update = $pdo->prepare('UPDATE players SET name=?, age=?, position=?, number=?, team_id=? WHERE id=?');
        $update->execute([$name,$age,$position,$number,$teamId,$id]);
        header('Location: index.php'); exit;
    }
}
$pageTitle = 'Edit player'; $navPrefix = '../'; $assetPrefix = '../';
require __DIR__ . '/../includes/header.php';
?>
<section class="panel narrow"><h1>Edit player</h1><?php if ($error): ?><p class="alert"><?= e($error) ?></p><?php endif; ?>
<form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label>Name<input name="name" required value="<?= e($_POST['name'] ?? $player['name']) ?>"></label>
<label>Age<input type="number" name="age" min="15" max="60" required value="<?= e((string)($_POST['age'] ?? $player['age'])) ?>"></label>
<label>Position<select name="position" required><?php foreach (['Goalkeeper','Defender','Midfielder','Forward'] as $pos): ?><option <?= (($_POST['position'] ?? $player['position']) === $pos) ? 'selected' : '' ?>><?= e($pos) ?></option><?php endforeach; ?></select></label>
<label>Shirt number<input type="number" name="number" min="1" max="99" required value="<?= e((string)($_POST['number'] ?? $player['number'])) ?>"></label>
<label>Team<select name="team_id" required><?php foreach ($teams as $team): ?><option value="<?= (int)$team['id'] ?>" <?= ((int)($_POST['team_id'] ?? $player['team_id']) === (int)$team['id']) ? 'selected' : '' ?>><?= e($team['name']) ?></option><?php endforeach; ?></select></label>
<button class="button" type="submit">Update player</button> <a href="index.php">Cancel</a></form></section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
