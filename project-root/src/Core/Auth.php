<?php

declare(strict_types=1);

namespace App\Core;

final class Auth
{
    private const SESSION_NAME = 'yokohama_session';

    public static function start(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
        session_name(self::SESSION_NAME);
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }

    public static function user(): ?array
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            if (!self::hasSessionCookie()) {
                return null;
            }

            self::start();
        }

        $user = $_SESSION['user'] ?? null;

        return is_array($user) ? $user : null;
    }

    public static function id(): ?int
    {
        $user = self::user();

        return $user === null ? null : (int) $user['id'];
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function isAdmin(): bool
    {
        $user = self::user();

        return $user !== null && ($user['role'] ?? '') === 'admin';
    }

    public static function login(array $user): void
    {
        self::start();
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'name' => (string) $user['name'],
            'email' => (string) $user['email'],
            'phone' => $user['phone'] !== null ? (string) $user['phone'] : null,
            'role' => (string) $user['role'],
        ];
    }

    public static function refresh(array $user): void
    {
        if (self::check()) {
            self::login($user);
        }
    }

    public static function logout(): void
    {
        self::start();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $params['path'],
                'domain' => $params['domain'],
                'secure' => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => 'Lax',
            ]);
        }
        session_destroy();
    }

    public static function requireLogin(): void
    {
        if (self::check()) {
            return;
        }

        self::flash('error', 'Сначала войдите в аккаунт.');
        header('Location: /auth');
        exit;
    }

    public static function requireAdmin(): void
    {
        if (self::isAdmin()) {
            return;
        }

        if (!self::check()) {
            self::flash('error', 'Сначала войдите в аккаунт.');
            header('Location: /auth');
            exit;
        }

        self::flash('error', 'Раздел доступен только администратору.');
        header('Location: /');
        exit;
    }

    public static function csrfToken(): string
    {
        self::start();
        if (!isset($_SESSION['_csrf']) || !is_string($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['_csrf'];
    }

    public static function csrfField(): string
    {
        return '<input type="hidden" name="_csrf" value="' . htmlspecialchars(
            self::csrfToken(),
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8',
        ) . '">';
    }

    public static function verifyCsrf(): bool
    {
        self::start();
        $token = $_POST['_csrf'] ?? null;
        $stored = $_SESSION['_csrf'] ?? null;

        return is_string($token)
            && is_string($stored)
            && $stored !== ''
            && hash_equals($stored, $token);
    }

    public static function flash(string $type, string $message): void
    {
        self::start();
        $_SESSION['_flash'][] = ['type' => $type, 'message' => $message];
    }

    public static function hasFlashes(): bool
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            if (!self::hasSessionCookie()) {
                return false;
            }

            self::start();
        }

        return !empty($_SESSION['_flash']);
    }

    public static function flashes(): array
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            if (!self::hasSessionCookie()) {
                return [];
            }

            self::start();
        }

        $flashes = $_SESSION['_flash'] ?? [];
        unset($_SESSION['_flash']);

        return is_array($flashes) ? $flashes : [];
    }

    private static function hasSessionCookie(): bool
    {
        $value = $_COOKIE[self::SESSION_NAME] ?? null;

        return is_string($value) && $value !== '';
    }
}
