<?php

declare(strict_types=1);

// Regenera o bloco "Dicas em vídeo" da home a partir de admin/src/InstagramEmbed.php.
// Uso: php scripts/render-home-embeds.php
require __DIR__ . '/../admin/src/InstagramEmbed.php';

use Portfolio\Cms\InstagramEmbed;

$path = __DIR__ . '/../index.html';
$html = (string) file_get_contents($path);
$start = '<!-- ig-embeds:start -->';
$end = '<!-- ig-embeds:end -->';
$from = strpos($html, $start);
$to = strpos($html, $end);
if ($from === false || $to === false || $to < $from) {
    fwrite(STDERR, "Marcadores ig-embeds não encontrados em index.html\n");
    exit(1);
}
$block = $start . "\n        " . InstagramEmbed::renderHome() . "\n        " . $end;
file_put_contents($path, substr($html, 0, $from) . $block . substr($html, $to + strlen($end)));
echo "Bloco da home atualizado.\n";
