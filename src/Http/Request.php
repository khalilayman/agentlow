<?php

declare(strict_types=1);

namespace App\Http;

final class Response
{
    public static function redirect(string $location, int $code = 302): never
    {
        header('Location: ' . $location, true, $code);
        exit;
    }

    public static function status(int $code, string $message = ''): void
    {
        $msg = $message !== '' ? $message : self::defaultMessage($code);
        $proto = $_SERVER['SERVER_PROTOCOL'] ?? 'HTTP/1.1';
        header($proto . ' ' . $code . ' ' . $msg, true, $code);
    }

    private static function defaultMessage(int $code): string
    {
        return match ($code) {
            400 => 'Bad Request',
            404 => 'Not Found',
            default => '',
        };
    }

    public static function setCookieUiMode(string $mode): void
    {
        $exp = time() + 7 * 24 * 60 * 60;
        setcookie('ui_mode', $mode, [
            'expires' => $exp,
            'path' => '/',
            'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            'httponly' => false,
            'samesite' => 'Lax',
        ]);
        $_COOKIE['ui_mode'] = $mode;
    }

    public static function getUiMode(): string
    {
        $m = $_COOKIE['ui_mode'] ?? 'comfortable';
        return $m === 'compact' ? 'compact' : 'comfortable';
    }
}

final class Request
{
    public static function method(): string
    {
        return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
    }

    public static function path(): string
    {
        $p = $_GET['path'] ?? '';
        if (is_string($p) && $p !== '') {
            return self::normalizePath($p);
        }
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        $q = strpos($uri, '?');
        if ($q !== false) {
            $uri = substr($uri, 0, $q);
        }
        $script = dirname($_SERVER['SCRIPT_NAME'] ?? '');
        if ($script !== '' && $script !== '/' && str_starts_with($uri, $script)) {
            $uri = substr($uri, strlen($script)) ?: '/';
        }
        return self::normalizePath($uri);
    }

    private static function normalizePath(string $path): string
    {
        $path = '/' . ltrim($path, '/');
        if ($path !== '/' && str_ends_with($path, '/')) {
            $path = rtrim($path, '/');
        }
        return $path === '' ? '/' : $path;
    }

    public static function queryString(string $key, ?string $default = null): ?string
    {
        if (!isset($_GET[$key])) {
            return $default;
        }
        $v = $_GET[$key];
        return is_string($v) ? $v : $default;
    }

    public static function postString(string $key): string
    {
        $v = $_POST[$key] ?? '';
        return is_string($v) ? trim($v) : '';
    }

    public static function postInt(string $key): ?int
    {
        $v = self::postString($key);
        if ($v === '') {
            return null;
        }
        if (!ctype_digit($v)) {
            return null;
        }
        return (int) $v;
    }
}

final class Url
{
    public static function base(): string
    {
        $script = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
        return dirname($script) === '/' || dirname($script) === '\\'
            ? $script
            : rtrim(dirname($script), '/') . '/index.php';
    }

    public static function to(string $path, array $query = []): string
    {
        $base = self::base();
        $q = array_merge(['path' => self::normalizePathArg($path)], $query);
        return $base . '?' . http_build_query($q);
    }

    private static function normalizePathArg(string $path): string
    {
        $path = '/' . ltrim($path, '/');
        return $path;
    }
}
