<?php

declare(strict_types=1);

namespace Portfolio\Cms;

use RuntimeException;

final class Csrf
{
    public static function token(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return (string) $_SESSION['csrf_token'];
    }

    public static function field(): string
    {
        return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(self::token(), ENT_QUOTES, 'UTF-8') . '">';
    }

    public static function verify(?string $token): void
    {
        if ($token === null || !hash_equals(self::token(), $token)) {
            throw new RuntimeException('A sessão do formulário expirou. Atualize a página e tente novamente.');
        }
    }
}
