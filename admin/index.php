<?php

declare(strict_types=1);
require __DIR__ . '/src/bootstrap.php';

use Portfolio\Cms\Auth;
use Portfolio\Cms\PostRepository;

$user = Auth::requireUser();
$posts = (new PostRepository())->all();
$pageTitle = 'Posts';
require __DIR__ . '/partials/header.php';
?>
<div class="page-head"><div><h1>Posts</h1><p class="muted">Olá, <?= htmlspecialchars($user['display_name'], ENT_QUOTES, 'UTF-8') ?>. O conteúdo publicado gera HTML, índice e sitemap.</p></div><a class="button button-primary" href="post-edit.php">Criar post</a></div>
<section class="posts">
<?php if ($posts === []): ?><div class="empty"><h2>Nenhum post importado</h2><p class="muted">Execute a importação inicial pelo instalador.</p></div><?php else: ?>
<table><thead><tr><th>Post</th><th>Status</th><th>Atualização</th><th>Ações</th></tr></thead><tbody>
<?php foreach ($posts as $post): ?>
<tr><td><strong><?= htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8') ?></strong><br><span class="muted">/blog/<?= htmlspecialchars($post['slug'], ENT_QUOTES, 'UTF-8') ?>/</span></td><td><span class="status status-<?= htmlspecialchars($post['status'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($post['status'], ENT_QUOTES, 'UTF-8') ?></span></td><td><?= htmlspecialchars((string) ($post['modified_at'] ?: $post['updated_at']), ENT_QUOTES, 'UTF-8') ?></td><td><div class="actions"><a href="post-edit.php?id=<?= (int) $post['id'] ?>">Editar</a><?php if ($post['status'] === 'published'): ?><a href="../blog/<?= rawurlencode($post['slug']) ?>/" target="_blank" rel="noopener">Abrir</a><?php endif; ?></div></td></tr>
<?php endforeach; ?>
</tbody></table>
<?php endif; ?>
</section>
<section class="panel" style="margin-top:22px">
  <h2>Manutenção</h2>
  <p class="muted">Se uma página publicada retornar 403, repare somente as permissões dos artigos, índice e sitemap gerenciados pelo CMS.</p>
  <form action="repair-permissions.php" method="post">
    <?= \Portfolio\Cms\Csrf::field() ?>
    <button class="button" type="submit">Reparar permissões públicas</button>
  </form>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
