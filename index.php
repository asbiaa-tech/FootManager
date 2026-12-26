<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/config/database.php';
$pageTitle = 'Dashboard';
$playerCount = (int)$pdo->query('SELECT COUNT(*) FROM players')->fetchColumn();
$teamCount = (int)$pdo->query('SELECT COUNT(*) FROM teams')->fetchColumn();
$matchCount = (int)$pdo->query('SELECT COUNT(*) FROM matches')->fetchColumn();
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <p class="eyebrow">CLUB MANAGEMENT</p>
  <h1>Manage your club in one place.</h1>
  <p>Keep track of players, teams and match information.</p>
  <a class="button" href="players/index.php">Manage players</a>
</section>
<section class="stats">
  <article class="stat"><span>Players</span><strong><?= $playerCount ?></strong></article>
  <article class="stat"><span>Teams</span><strong><?= $teamCount ?></strong></article>
  <article class="stat"><span>Matches</span><strong><?= $matchCount ?></strong></article>
</section>
<section class="panel">
  <h2>Welcome to FootManager</h2>
  <p>This starter project includes a PDO database connection, a player CRUD module, registration/login, CSRF protection and sample data.</p>
  <p><strong>First step:</strong> import <code>sql/base.sql</code> in phpMyAdmin.</p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
