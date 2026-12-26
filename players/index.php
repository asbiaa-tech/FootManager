
<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';

require_login();

// Pagination settings
$perPage = 5;
$page = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;

// Count total players
$totalStmt = $pdo->query('SELECT COUNT(*) FROM players');
$totalPlayers = (int) $totalStmt->fetchColumn();

$totalPages = max(1, (int) ceil($totalPlayers / $perPage));
$page = min($page, $totalPages);

$offset = ($page - 1) * $perPage;

// Get players for current page
$stmt = $pdo->prepare(
    'SELECT p.*, t.name AS team_name
     FROM players p
     JOIN teams t ON p.team_id = t.id
     ORDER BY p.id DESC
     LIMIT :limit OFFSET :offset'
);

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();

$players = $stmt->fetchAll();

$pageTitle = 'Players';
$navPrefix = '../';
$assetPrefix = '../';

require __DIR__ . '/../includes/header.php';
?>

<div class="page-heading">
    <div>
        <p class="eyebrow">SQUAD</p>
        <h1>Players</h1>
    </div>

    <?php if (is_admin()): ?>
        <a class="button" href="create.php">+ Add player</a>
    <?php endif; ?>
</div>

<div class="panel table-wrap">
<table>
<thead>
<tr>
    <th>Name</th>
    <th>Age</th>
    <th>Position</th>
    <th>Number</th>
    <th>Team</th>
    <?php if (is_admin()): ?>
        <th>Actions</th>
    <?php endif; ?>
</tr>
</thead>

<tbody>

<?php foreach ($players as $p): ?>
<tr>
    <td><?= e($p['name']) ?></td>
    <td><?= (int)$p['age'] ?></td>
    <td><?= e($p['position']) ?></td>
    <td><?= (int)$p['number'] ?></td>
    <td><?= e($p['team_name']) ?></td>

    <?php if (is_admin()): ?>
    <td class="actions">
        <a href="edit.php?id=<?= (int)$p['id'] ?>">Edit</a>

        <form class="inline" method="post" action="delete.php"
              onsubmit="return confirm('Delete this player?');">
            <input type="hidden" name="csrf_token"
                   value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="id"
                   value="<?= (int)$p['id'] ?>">
            <button class="link danger" type="submit">Delete</button>
        </form>
    </td>
    <?php endif; ?>
</tr>
<?php endforeach; ?>

<?php if (!$players): ?>
<tr>
    <td colspan="<?= is_admin() ? 6 : 5 ?>">No players yet.</td>
</tr>
<?php endif; ?>

</tbody>
</table>
</div>

<?php if ($totalPages > 1): ?>
<div class="pagination">
    <?php if ($page > 1): ?>
        <a href="?page=<?= $page - 1 ?>">Previous</a>
    <?php endif; ?>

    <span>Page <?= $page ?> of <?= $totalPages ?></span>

    <?php if ($page < $totalPages): ?>
        <a href="?page=<?= $page + 1 ?>">Next</a>
    <?php endif; ?>
</div>
<?php endif; ?>

<?php require __DIR__ . '/../includes/footer.php'; ?>
