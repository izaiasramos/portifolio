<?php

declare(strict_types=1);
require __DIR__ . '/src/bootstrap.php';

use Portfolio\Cms\Auth;
use Portfolio\Cms\Csrf;
use Portfolio\Cms\Flash;
use Portfolio\Cms\Generator;

Auth::requireUser();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método não permitido.');
}

try {
    Csrf::verify($_POST['csrf_token'] ?? null);
    $paths = (new Generator())->repairPublicPermissions();
    Flash::set('success', 'Permissões reparadas em ' . count($paths) . ' caminhos públicos.');
} catch (Throwable $exception) {
    Flash::set('error', $exception->getMessage());
}

header('Location: index.php', true, 303);
