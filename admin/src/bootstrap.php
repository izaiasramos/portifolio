<?php

declare(strict_types=1);

const CMS_ROOT = __DIR__ . '/..';
const PROJECT_ROOT = __DIR__ . '/../..';

spl_autoload_register(static function (string $class): void {
    $prefix = 'Portfolio\\Cms\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relative = substr($class, strlen($prefix));
    $path = __DIR__ . '/' . str_replace('\\', '/', $relative) . '.php';
    if (is_file($path)) {
        require $path;
    }
});

$configFile = CMS_ROOT . '/config.php';
if (!is_file($configFile)) {
    $configFile = CMS_ROOT . '/config.example.php';
}

/** @var array<string, mixed> $config */
$config = require $configFile;
$GLOBALS['cms_config'] = $config;

date_default_timezone_set((string) ($config['app']['timezone'] ?? 'America/Sao_Paulo'));

if (PHP_SAPI !== 'cli') {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || ((bool) ($config['app']['trust_proxy'] ?? false) && ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    if (($config['security']['require_https'] ?? true) && !$isHttps) {
        http_response_code(403);
        exit('O painel administrativo exige HTTPS.');
    }
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Strict');
    if ($isHttps) {
        ini_set('session.cookie_secure', '1');
    }
    session_name((string) ($config['app']['session_name'] ?? 'portfolio_cms'));
    session_start();
}

function cms_config(?string $path = null, mixed $default = null): mixed
{
    $value = $GLOBALS['cms_config'] ?? [];
    if ($path === null || $path === '') {
        return $value;
    }

    foreach (explode('.', $path) as $segment) {
        if (!is_array($value) || !array_key_exists($segment, $value)) {
            return $default;
        }
        $value = $value[$segment];
    }

    return $value;
}

function cms_url(string $path = ''): string
{
    $base = rtrim((string) cms_config('app.base_url', ''), '/');
    return $base . '/' . ltrim($path, '/');
}
