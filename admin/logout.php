<?php

declare(strict_types=1);
require __DIR__ . '/src/bootstrap.php';

use Portfolio\Cms\Auth;
use Portfolio\Cms\Csrf;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método não permitido');
}
Csrf::verify($_POST['csrf_token'] ?? null);
Auth::logout();
header('Location: login.php', true, 303);
