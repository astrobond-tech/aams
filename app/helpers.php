<?php

function app_config(string $key, $default = null)
{
    static $config = null;

    if ($config === null) {
        $config = require __DIR__ . '/../config/app.php';
    }

    return $config[$key] ?? $default;
}

function app_base_path(): string
{
    static $resolved = null;

    if ($resolved !== null) {
        return $resolved;
    }

    $configured = app_config('base_path');

    if ($configured !== null && $configured !== '') {
        $resolved = rtrim((string) $configured, '/');
        return $resolved;
    }

    $scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php')), '/');

    if ($scriptDir === '' || $scriptDir === '.') {
        $resolved = '';
        return $resolved;
    }

    $resolved = $scriptDir;
    return $resolved;
}

function public_is_docroot(): bool
{
    static $resolved = null;

    if ($resolved !== null) {
        return $resolved;
    }

    $configured = app_config('public_is_docroot');

    if ($configured !== null) {
        $resolved = (bool) $configured;
        return $resolved;
    }

    $docRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '';
    $publicDir = realpath(__DIR__ . '/../public') ?: '';

    if ($docRoot === '' || $publicDir === '') {
        $resolved = false;
        return $resolved;
    }

    $resolved = str_replace('\\', '/', $docRoot) === str_replace('\\', '/', $publicDir);
    return $resolved;
}

function base_url(string $path = ''): string
{
    $base = app_base_path();
    $path = ltrim($path, '/');

    if ($path === '') {
        return $base !== '' ? $base : '/';
    }

    return ($base !== '' ? $base . '/' : '/') . $path;
}

function asset_url(string $path = ''): string
{
    $path = ltrim($path, '/');
    $prefix = public_is_docroot() ? '' : 'public/';

    return base_url($prefix . $path);
}

function request_base_paths(): array
{
    $paths = [];

    $configured = app_base_path();
    if ($configured !== '') {
        $paths[] = $configured;
        $paths[] = $configured . '/public';
    }

    $scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php')), '/');
    if ($scriptDir !== '' && $scriptDir !== '.') {
        $paths[] = $scriptDir;
    }

    $paths = array_values(array_unique(array_filter($paths)));
    usort($paths, fn ($a, $b) => strlen($b) <=> strlen($a));

    return $paths;
}

function resolve_request_path(): string
{
    $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

    foreach (request_base_paths() as $basePath) {
        if (str_starts_with($uri, $basePath)) {
            $uri = substr($uri, strlen($basePath)) ?: '/';
            break;
        }
    }

    $uri = '/' . trim($uri, '/');

    return $uri === '/' ? '/' : rtrim($uri, '/');
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function view(string $name, array $data = []): void
{
    extract($data, EXTR_SKIP);
    require __DIR__ . '/Views/' . str_replace('.', '/', $name) . '.php';
}

function redirect(string $path): void
{
    header('Location: ' . base_url($path));
    exit;
}

function flash(string $key, ?string $value = null)
{
    if ($value !== null) {
        $_SESSION['_flash'][$key] = $value;
        return null;
    }

    $message = $_SESSION['_flash'][$key] ?? null;
    unset($_SESSION['_flash'][$key]);

    return $message;
}

function auth_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function is_logged_in(): bool
{
    return auth_user() !== null;
}

function require_auth(): void
{
    if (!is_logged_in()) {
        flash('error', 'Please sign in to continue.');
        redirect('/login');
    }
}

function auth_display_name(): string
{
    $user = auth_user();

    if ($user === null) {
        return '';
    }

    $name = trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''));

    return $name !== '' ? $name : ($user['username'] ?? '');
}
