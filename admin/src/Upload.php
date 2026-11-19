<?php

declare(strict_types=1);

namespace Portfolio\Cms;

use RuntimeException;

final class Upload
{
    private const TYPES = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];

    public static function image(array $file): string
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Não foi possível receber a imagem.');
        }
        $size = (int)($file['size'] ?? 0);
        if ($size < 1 || $size > (int)cms_config('security.upload_max_bytes', 5242880)) {
            throw new RuntimeException('A imagem ultrapassa o limite permitido.');
        }
        $temporary = (string)($file['tmp_name'] ?? '');
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($temporary);
        if (!is_string($mime) || !isset(self::TYPES[$mime])) {
            throw new RuntimeException('Envie uma imagem JPEG, PNG ou WebP válida.');
        }
        $dimensions = @getimagesize($temporary);
        if (!$dimensions || $dimensions[0] < 300 || $dimensions[1] < 200 || $dimensions[0] > 6000 || $dimensions[1] > 6000) {
            throw new RuntimeException('A imagem precisa ter entre 300×200 e 6000×6000 pixels.');
        }
        $directory = PROJECT_ROOT . '/assets/img/blog/uploads';
        if (!is_dir($directory) && !mkdir($directory, 0750, true) && !is_dir($directory)) {
            throw new RuntimeException('Não foi possível criar o diretório de imagens.');
        }
        $extension = self::TYPES[$mime];
        $name = date('Y/m');
        $targetDirectory = $directory . '/' . $name;
        if (!is_dir($targetDirectory) && !mkdir($targetDirectory, 0750, true) && !is_dir($targetDirectory)) {
            throw new RuntimeException('Não foi possível criar o diretório mensal.');
        }
        self::protectDirectory($directory);
        $filename = bin2hex(random_bytes(16)) . '.' . $extension;
        if (!move_uploaded_file($temporary, $targetDirectory . '/' . $filename)) {
            throw new RuntimeException('Não foi possível salvar a imagem.');
        }
        return '/assets/img/blog/uploads/' . $name . '/' . $filename;
    }

    private static function protectDirectory(string $directory): void
    {
        $rules = "Options -Indexes\n<FilesMatch \"\\.(?:php|phtml|phar|cgi|pl|py|sh)$\">\n  Require all denied\n</FilesMatch>\n<IfModule mod_php.c>\n  php_flag engine off\n</IfModule>\n";
        $path = $directory . '/.htaccess';
        if (!is_file($path)) file_put_contents($path, $rules, LOCK_EX);
    }
}
