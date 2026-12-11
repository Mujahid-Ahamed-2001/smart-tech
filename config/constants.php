<?php

// Load simple KEY=VALUE environment files without adding a runtime dependency.
$envFile = dirname(__DIR__) . '/.env';
if (is_file($envFile) && is_readable($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#' || strpos($line, '=') === false) continue;
        [$key, $value] = explode('=', $line, 2);
        $key = trim($key);
        $value = trim(trim($value), "\"'");
        if ($key !== '' && getenv($key) === false) {
            putenv($key . '=' . $value);
            $_ENV[$key] = $value;
        }
    }
}

$readEnvValue = static function (string $key, $default = null) {
    $value = getenv($key);
    return $value === false ? $default : $value;
};

if (!defined('APP_ENV')) define('APP_ENV', (string) $readEnvValue('APP_ENV', 'development'));
if (!defined('APP_DEBUG')) define('APP_DEBUG', filter_var($readEnvValue('APP_DEBUG', APP_ENV === 'development'), FILTER_VALIDATE_BOOLEAN));
if (!defined('SITE_NAME')) define('SITE_NAME', (string) $readEnvValue('SITE_NAME', 'Smart Tech Solutions'));

$defaultBaseUrl = 'http://localhost/smart-tech';
if (!defined('BASE_URL')) define('BASE_URL', rtrim((string) $readEnvValue('APP_URL', $defaultBaseUrl), '/'));
$basePath = '/' . trim((string) (parse_url(BASE_URL, PHP_URL_PATH) ?: ''), '/');
if ($basePath === '/') $basePath = '';
if (!defined('APP_BASE_PATH')) define('APP_BASE_PATH', $basePath);
if (!defined('SESSION_COOKIE_PATH')) define('SESSION_COOKIE_PATH', ($basePath ?: '/') . ($basePath === '' ? '' : '/'));
unset($readEnvValue);
