<?php

declare(strict_types=1);
require __DIR__ . '/src/bootstrap.php';

use Portfolio\Cms\Csrf;
use Portfolio\Cms\Database;
use Portfolio\Cms\Importer;

$configured = is_file(__DIR__ . '/config.php');
$installed = is_file(__DIR__ . '/storage/installed.lock');
$error = null;
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
    $requiredExtensions = ['pdo_mysql', 'dom', 'fileinfo', 'json', 'mbstring'];
    foreach ($requiredExtensions as $extension) {
        if (!extension_loaded($extension)) throw new RuntimeException('A hospedagem precisa habilitar a extensão PHP ' . $extension . '.');
    }
    if (PHP_VERSION_ID < 80100) throw new RuntimeException('O CMS requer PHP 8.1 ou superior.');
    Csrf::verify($_POST['csrf_token'] ?? null);
        if (!$configured) throw new RuntimeException('Crie admin/config.php antes de instalar.');
        if ($installed) throw new RuntimeException('O CMS já foi instalado.');
        $email = mb_strtolower(trim((string)($_POST['email']??'')));
        $name = trim((string)($_POST['display_name']??''));
        $password = (string)($_POST['password']??'');
        if (!filter_var($email,FILTER_VALIDATE_EMAIL)) throw new RuntimeException('Informe um e-mail válido.');
        if ($name==='') throw new RuntimeException('Informe seu nome.');
        if (strlen($password)<12) throw new RuntimeException('A senha precisa ter pelo menos 12 caracteres.');
        $pdo=Database::connection();
        $schema=(string)file_get_contents(__DIR__.'/database/schema.sql');
        $pdo->exec($schema);
        if ((int)$pdo->query('SELECT COUNT(*) FROM cms_users')->fetchColumn() > 0) {
            throw new RuntimeException('Já existe um administrador. A instalação foi bloqueada.');
        }
        $statement=$pdo->prepare('INSERT INTO cms_users (email,password_hash,display_name) VALUES (:email,:password_hash,:display_name)');
        $statement->execute(['email'=>$email,'password_hash'=>password_hash($password,PASSWORD_DEFAULT),'display_name'=>$name]);
        $userId=(int)$pdo->lastInsertId();
        $posts=(new Importer())->importAll($userId);
        if(!is_dir(__DIR__.'/storage')&&!mkdir(__DIR__.'/storage',0750,true)&&!is_dir(__DIR__.'/storage'))throw new RuntimeException('Não foi possível criar admin/storage.');
        file_put_contents(__DIR__.'/storage/installed.lock',date(DATE_ATOM),LOCK_EX);
        $success='Instalação concluída. '.count($posts).' posts importados sem alterar os HTMLs públicos.';
        $installed=true;
    } catch(Throwable $exception){$error=$exception->getMessage();}
}
$pageTitle='Instalar CMS';require __DIR__.'/partials/header.php';
?>
<div class="auth-wrap"><section class="auth-card"><h1>Instalar CMS</h1>
<?php if($error):?><div class="notice notice-error"><?= htmlspecialchars($error,ENT_QUOTES,'UTF-8') ?></div><?php endif;?>
<?php if($success):?><div class="notice notice-success"><?= htmlspecialchars($success,ENT_QUOTES,'UTF-8') ?></div><a class="button button-primary" href="login.php">Entrar no painel</a>
<?php elseif($installed):?><p class="muted">O CMS já está instalado. O instalador permanece bloqueado.</p><a class="button button-primary" href="login.php">Entrar no painel</a>
<?php elseif(!$configured):?><p>Copie <code>config.example.php</code> para <code>config.php</code>, informe o MySQL da Locaweb e recarregue esta página.</p>
<?php else:?><p class="muted">O instalador cria as tabelas, o primeiro administrador e importa os sete posts atuais. Nenhum HTML público será reescrito agora.</p><form method="post"><?= Csrf::field() ?><div class="field"><label for="display_name">Nome</label><input id="display_name" name="display_name" required autocomplete="name"></div><div class="field"><label for="email">E-mail</label><input id="email" name="email" type="email" required autocomplete="username"></div><div class="field"><label for="password">Senha</label><input id="password" name="password" type="password" minlength="12" required autocomplete="new-password"><small>Use pelo menos 12 caracteres e uma senha exclusiva.</small></div><button class="button button-primary" type="submit">Instalar e importar posts</button></form><?php endif;?></section></div>
<?php require __DIR__.'/partials/footer.php'; ?>
