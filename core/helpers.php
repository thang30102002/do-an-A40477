<?php

function site_url(string $path = ''): string
{
    $base = defined('BASE_URL') ? rtrim((string) BASE_URL, '/') : '';
    $script = ($base === '' ? '' : $base) . '/index.php';
    if ($path === '') {
        return $script;
    }
    return $script . '/' . ltrim(str_replace('\\', '/', $path), '/');
}

function asset_url(string $path): string
{
    $path = ltrim($path, '/');
    $base = defined('BASE_URL') ? rtrim((string) BASE_URL, '/') : '';
    return ($base === '' ? '' : $base) . '/' . $path;
}

function set_flash(string $type, string $message): void
{
    $_SESSION['_flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    if (empty($_SESSION['_flash'])) {
        return null;
    }
    $f = $_SESSION['_flash'];
    unset($_SESSION['_flash']);
    return $f;
}

function auth(): ?array
{
    return $_SESSION['auth'] ?? null;
}

function auth_check(string $role): bool
{
    $a = auth();
    return $a && ($a['role'] ?? '') === $role;
}
