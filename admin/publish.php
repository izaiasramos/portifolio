<?php

declare(strict_types=1);
require __DIR__ . '/src/bootstrap.php';

use Portfolio\Cms\Auth;
use Portfolio\Cms\Csrf;
use Portfolio\Cms\Flash;
use Portfolio\Cms\Generator;

Auth::requireUser();
$id = (int) ($_GET['id'] ?? 0);
$token = (string) ($_GET['token'] ?? '');
if ($id < 1 || empty($_SESSION['publish_token']) || !hash_equals((string) $_SESSION['publish_token'], $token)) {
    http_response_code(400);
    exit('Solicitação de publicação inválida.');
}
unset($_SESSION['publish_token']);
Csrf::verify($token);
try {
    if (!extension_loaded('pdo_mysql') || !extension_loaded('dom') || !extension_loaded('fileinfo')) {
        throw new RuntimeException('A hospedagem precisa habilitar PDO MySQL, DOM e fileinfo.');
    }
    $files = (new Generator())->publish($id);
    Flash::set('success', 'Publicação concluída. ' . count($files) . ' arquivos atualizados.');
} catch (Throwable $exception) {
    Flash::set('error', $exception->getMessage());
}
header('Location: post-edit.php?id=' . $id, true, 303);
