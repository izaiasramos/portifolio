<?php

declare(strict_types=1);

namespace Portfolio\Cms;

use PDO;

final class Auth
{
    public static function user(): ?array
    {
        $user = $_SESSION['cms_user'] ?? null;
        if (!is_array($user)) {
            return null;
        }

        $idleSeconds = (int) cms_config('security.session_idle_minutes', 60) * 60;
        if (time() - (int) ($_SESSION['cms_last_activity'] ?? 0) > $idleSeconds) {
            self::logout();
            return null;
        }

        $_SESSION['cms_last_activity'] = time();
        return $user;
    }

    public static function id(): ?int
    {
        return isset($_SESSION['cms_user']['id']) ? (int) $_SESSION['cms_user']['id'] : null;
    }

    public static function requireUser(): array
    {
        $user = self::user();
        if ($user === null) {
            $next = rawurlencode($_SERVER['REQUEST_URI'] ?? '/admin/');
            header('Location: login.php?next=' . $next, true, 302);
            exit;
        }
        return $user;
    }

    public static function attempt(string $email, string $password): bool
    {
        $email = mb_strtolower(trim($email));
        $pdo = Database::connection();
        $ipHash = hash('sha256', self::clientIp());
        $window = max(1, (int) cms_config('security.login_window_minutes', 15));
        $limit = max(1, (int) cms_config('security.login_max_attempts', 5));

        $cleanup = $pdo->prepare('DELETE FROM cms_login_attempts WHERE attempted_at < DATE_SUB(NOW(), INTERVAL 1 DAY)');
        $cleanup->execute();

        $count = $pdo->prepare('SELECT COUNT(*) FROM cms_login_attempts WHERE email = :email AND ip_hash = :ip_hash AND succeeded = 0 AND attempted_at >= DATE_SUB(NOW(), INTERVAL :window MINUTE)');
        $count->bindValue(':email', $email);
        $count->bindValue(':ip_hash', $ipHash);
        $count->bindValue(':window', $window, PDO::PARAM_INT);
        $count->execute();
        if ((int) $count->fetchColumn() >= $limit) {
            return false;
        }

        $query = $pdo->prepare('SELECT id, email, password_hash, display_name FROM cms_users WHERE email = :email AND is_active = 1 LIMIT 1');
        $query->execute(['email' => $email]);
        $user = $query->fetch();
        $success = is_array($user) && password_verify($password, (string) $user['password_hash']);

        $attempt = $pdo->prepare('INSERT INTO cms_login_attempts (email, ip_hash, succeeded) VALUES (:email, :ip_hash, :succeeded)');
        $attempt->execute(['email' => $email, 'ip_hash' => $ipHash, 'succeeded' => $success ? 1 : 0]);

        if (!$success) {
            usleep(random_int(150000, 350000));
            return false;
        }

        session_regenerate_id(true);
        $_SESSION['cms_user'] = [
            'id' => (int) $user['id'],
            'email' => (string) $user['email'],
            'display_name' => (string) $user['display_name'],
        ];
        $_SESSION['cms_last_activity'] = time();
        unset($_SESSION['csrf_token']);

        $pdo->prepare('UPDATE cms_users SET last_login_at = NOW() WHERE id = :id')->execute(['id' => $user['id']]);
        Audit::record('login', null);
        return true;
    }

    public static function logout(): void
    {
        if (isset($_SESSION['cms_user'])) {
            Audit::record('logout', null);
        }
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
    }

    private static function clientIp(): string
    {
        if ((bool) cms_config('app.trust_proxy', false) && !empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            return trim(explode(',', (string) $_SERVER['HTTP_X_FORWARDED_FOR'])[0]);
        }
        return (string) ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
    }
}
