<?php

session_start();

define('APP_NAME', 'TaskFlow');
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'taskflow_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('BASE_URL', 'index.php');

define('PRIMARY_COLOR', '#8B5CF6');
define('BACKGROUND_COLOR', '#F4F6FB');

function siteUrl(string $page = '', array $params = []): string
{
    $query = ['page' => $page];
    if (!empty($params)) {
        $query = array_merge($query, $params);
    }

    return BASE_URL . '?' . http_build_query($query);
}

function redirectTo(string $page = '', array $params = []): void
{
    header('Location: ' . siteUrl($page, $params));
    exit;
}

function old(string $key, $default = '')
{
    return $_POST[$key] ?? $default;
}
