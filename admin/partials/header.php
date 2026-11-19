<?php

declare(strict_types=1);

use Portfolio\Cms\Auth;
use Portfolio\Cms\Flash;

$pageTitle = $pageTitle ?? 'Painel do blog';
$user = Auth::user();
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow, noarchive">
  <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?> | Blog Admin</title>
  <link rel="stylesheet" href="assets/admin.css">
</head>
<body>
<header class="topbar">
  <a class="brand" href="index.php">izaias<span>.cms</span></a>
  <?php if ($user): ?>
    <nav aria-label="Administração">
      <a href="post-edit.php">Novo post</a>
      <a href="../blog/" target="_blank" rel="noopener">Ver blog</a>
      <form action="logout.php" method="post" class="inline-form">
        <?= \Portfolio\Cms\Csrf::field() ?>
        <button type="submit" class="link-button">Sair</button>
      </form>
    </nav>
  <?php endif; ?>
</header>
<main class="admin-main">
<?php foreach (Flash::pull() as $flash): ?>
  <div class="notice notice-<?= htmlspecialchars((string) $flash['type'], ENT_QUOTES, 'UTF-8') ?>" role="status">
    <?= htmlspecialchars((string) $flash['message'], ENT_QUOTES, 'UTF-8') ?>
  </div>
<?php endforeach; ?>
