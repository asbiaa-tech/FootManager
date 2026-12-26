<?php
$pageTitle = $pageTitle ?? 'FootManager';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> | FootManager</title>
  <link rel="stylesheet" href="<?= e($assetPrefix ?? '') ?>assets/style.css">
</head>
<body>
<header class="topbar">
  <a class="brand" href="<?= e($navPrefix ?? '') ?>index.php">⚽ FootManager</a>
  <nav>
    <a href="<?= e($navPrefix ?? '') ?>index.php">Dashboard</a>
    <a href="<?= e($navPrefix ?? '') ?>players/index.php">Players</a>
    <a href="<?= e($navPrefix ?? '') ?>teams/index.php">Teams</a>
    <?php if (!empty($_SESSION['user_id'])): ?>
      <span class="muted">Hi, <?= e($_SESSION['user_name'] ?? 'User') ?></span>
      <a href="<?= e($navPrefix ?? '') ?>logout.php">Logout</a>
    <?php else: ?>
      <a href="<?= e($navPrefix ?? '') ?>login.php">Login</a>
      <a href="<?= e($navPrefix ?? '') ?>register.php">Register</a>
    <?php endif; ?>
  </nav>
</header>
<main class="container">
