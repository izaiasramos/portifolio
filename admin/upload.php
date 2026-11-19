<?php

declare(strict_types=1);
require __DIR__ . '/src/bootstrap.php';

use Portfolio\Cms\Audit;
use Portfolio\Cms\Auth;
use Portfolio\Cms\Csrf;
use Portfolio\Cms\Upload;

Auth::requireUser();
header('Content-Type: application/json; charset=UTF-8');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error'=>'Método não permitido']);
    exit;
}
try {
    Csrf::verify($_POST['csrf_token'] ?? null);
    $path = Upload::image($_FILES['image'] ?? []);
    Audit::record('image_uploaded', null, ['path'=>$path]);
    echo json_encode(['path'=>$path], JSON_UNESCAPED_SLASHES);
} catch (Throwable $exception) {
    http_response_code(422);
    echo json_encode(['error'=>$exception->getMessage()], JSON_UNESCAPED_UNICODE);
}
