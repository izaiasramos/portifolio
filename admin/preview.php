<?php

declare(strict_types=1);
require __DIR__ . '/src/bootstrap.php';

use Portfolio\Cms\Auth;
use Portfolio\Cms\Generator;
use Portfolio\Cms\PostRepository;

Auth::requireUser();
$id = (int) ($_GET['id'] ?? 0);
$post = (new PostRepository())->find($id);
if (!$post) { http_response_code(404); exit('Post não encontrado.'); }
header('Content-Type: text/html; charset=UTF-8');
header('X-Robots-Tag: noindex, nofollow, noarchive');
echo (new Generator())->renderPost($post);
