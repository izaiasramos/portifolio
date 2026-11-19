<?php

declare(strict_types=1);
require __DIR__ . '/src/bootstrap.php';

use Portfolio\Cms\Auth;
use Portfolio\Cms\Csrf;

if (Auth::user()) {
    header('Location: index.php');
    exit;
}
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        Csrf::verify($_POST['csrf_token'] ?? null);
        if (Auth::attempt((string) ($_POST['email'] ?? ''), (string) ($_POST['password'] ?? ''))) {
            header('Location: index.php', true, 303);
            exit;
        }
        $error = 'E-mail ou senha inválidos, ou tentativas temporariamente bloqueadas.';
    } catch (Throwable $exception) {
        $error = $exception->getMessage();
    }
}
$pageTitle = 'Entrar';
require __DIR__ . '/partials/header.php';
?>
<div class="auth-wrap"><section class="auth-card">
  <h1>Administrar blog</h1>
  <p class="muted">Entre para criar, revisar e publicar artigos.</p>
  <?php if ($error): ?><div class="notice notice-error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
  <form method="post">
    <?= Csrf::field() ?>
    <div class="field"><label for="email">E-mail</label><input id="email" name="email" type="email" required autocomplete="username"></div>
    <div class="field"><label for="password">Senha</label><input id="password" name="password" type="password" required autocomplete="current-password"></div>
    <button class="button button-primary" type="submit">Entrar</button>
  </form>
</section></div>
<?php require __DIR__ . '/partials/footer.php'; ?>
