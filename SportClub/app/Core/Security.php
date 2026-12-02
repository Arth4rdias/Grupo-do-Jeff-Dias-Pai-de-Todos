<?php
declare(strict_types=1);
namespace App\Core;

final class Security
{
    public static function e(mixed $value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function csrfToken(): string
    {
        if (empty($_SESSION['_csrf'])) $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        return $_SESSION['_csrf'];
    }

    public static function verifyCsrf(): void
    {
        $sent = (string)($_POST['_csrf'] ?? '');
        if ($sent === '' || !hash_equals((string)($_SESSION['_csrf'] ?? ''), $sent)) {
            http_response_code(419);
            exit('Sessão do formulário expirada. Volte e tente novamente.');
        }
    }

    public static function requireLogin(): array
    {
        if (empty($_SESSION['user'])) {
            header('Location: ?r=login'); exit;
        }
        return $_SESSION['user'];
    }

    public static function requireRole(array $roles): array
    {
        $user = self::requireLogin();
        if (!in_array($user['role'], $roles, true)) {
            http_response_code(403); exit('Você não tem permissão para acessar esta área.');
        }
        return $user;
    }
}
