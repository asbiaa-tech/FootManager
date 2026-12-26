<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';
require_admin();
$error = '';
$teams = $pdo->query('SELECT id, name FROM teams ORDER BY name')->fetchAll();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['name'] ?? '');
    $age = filter_input(INPUT_POST, 'age', FILTER_VALIDATE_INT);
    $position = trim($_POST['position'] ?? '');
    $number = filter_input(INPUT_POST, 'number', FILTER_VALIDATE_INT);
    $teamId = filter_input(INPUT_POST, 'team_id', FILTER_VALIDATE_INT);
    $validPositions = ['Goalkeeper', 'Defender', 'Midfielder', 'Forward'];

$teamCheck = $pdo->prepare('SELECT COUNT(*) FROM teams WHERE id = ?');
$teamCheck->execute([$teamId]);
$teamExists = (int) $teamCheck->fetchColumn() > 0;

if (
    $name === '' ||
    $age === false || $age < 15 || $age > 60 ||
    !in_array($position, $validPositions, true) ||
    $number === false || $number < 1 || $number > 99 ||
    !$teamExists
) {
        $error = 'Please complete all fields with valid values.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO players (name, age, position, number, team_id) VALUES (:name, :age, :position, :number, :team_id)');
        $stmt->execute(['name'=>$name, 'age'=>$age, 'position'=>$position, 'number'=>$number, 'team_id'=>$teamId]);
        header('Location: index.php'); exit;
    }
}
$pageTitle = 'Add player'; $navPrefix = '../'; $assetPrefix = '../';
require __DIR__ . '/../includes/header.php';
?>
<section class="panel narrow"><h1>Add player</h1><?php if ($error): ?><p class="alert"><?= e($error) ?></p><?php endif; ?>
<form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label>Name<input name="name" required maxlength="100" value="<?= e($_POST['name'] ?? '') ?>"></label>
<label>Age<input type="number" name="age" min="15" max="60" required value="<?= e($_POST['age'] ?? '') ?>"></label>
<label>Position<select name="position" required><option value="">Choose position</option><?php foreach (['Goalkeeper','Defender','Midfielder','Forward'] as $pos): ?><option <?= (($_POST['position'] ?? '') === $pos) ? 'selected' : '' ?>><?= e($pos) ?></option><?php endforeach; ?></select></label>
<label>Shirt number<input type="number" name="number" min="1" max="99" required value="<?= e($_POST['number'] ?? '') ?>"></label>
<label>Team<select name="team_id" required><option value="">Choose team</option><?php foreach ($teams as $team): ?><option value="<?= (int)$team['id'] ?>"
<?= ((string)($_POST['team_id'] ?? '') === (string)$team['id']) ? 'selected' : '' ?>>
<?= e($team['name']) ?>
</option><?php endforeach; ?></select></label>
<button class="button" type="submit">Save player</button> <a href="index.php">Cancel</a></form></section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
