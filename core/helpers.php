<?php

/** Escape a value for an HTML text or quoted attribute context. */
function e($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Return a site URL based on BASE_URL. */
function site_url(string $path = ''): string
{
    $base = defined('BASE_URL') ? rtrim((string) BASE_URL, '/') : '';
    return $base . ($path === '' ? '' : '/' . ltrim($path, '/'));
}

/** Return an asset URL. */
function asset_url(string $path = ''): string
{
    return site_url('Assets/' . ltrim($path, '/'));
}

/** Redirect to a local application path or an explicitly absolute URL. */
function redirect_to(string $path, int $statusCode = 302): void
{
    if (headers_sent()) {
        throw new RuntimeException('Cannot redirect after response output.');
    }
    if (!in_array($statusCode, [301, 302, 303, 307, 308], true)) {
        throw new InvalidArgumentException('Invalid redirect status.');
    }
    $url = site_url($path);
    header('Location: ' . str_replace(["\r", "\n"], '', $url), true, $statusCode);
    exit;
}

function request_method(): string
{
    return strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));
}

function is_get(): bool { return request_method() === 'GET'; }
function is_post(): bool { return request_method() === 'POST'; }

function is_ajax(): bool
{
    return strtolower((string) ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '')) === 'xmlhttprequest';
}

/** Start a session with safe cookie defaults. Call before output. */
function configure_session(): bool
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return true;
    }
    if (headers_sent()) {
        throw new RuntimeException('Session must be configured before output.');
    }
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.use_trans_sid', '0');
    $secure = (!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    session_name('smarttech_session');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => defined('SESSION_COOKIE_PATH') ? SESSION_COOKIE_PATH : '/',
        'secure' => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    return session_start();
}

function session_get(string $key, $default = null)
{
    return $_SESSION[$key] ?? $default;
}

function session_set(string $key, $value): void
{
    configure_session();
    $_SESSION[$key] = $value;
}

function regenerate_session_id(bool $deleteOld = true): bool
{
    configure_session();
    return session_regenerate_id($deleteOld);
}

function destroy_session(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        return;
    }
    $_SESSION = [];
    $params = session_get_cookie_params();
    if (ini_get('session.use_cookies')) {
        setcookie(session_name(), '', [
            'expires' => time() - 42000,
            'path' => $params['path'],
            'domain' => $params['domain'],
            'secure' => $params['secure'],
            'httponly' => $params['httponly'],
            'samesite' => $params['samesite'] ?? 'Lax',
        ]);
    }
    session_destroy();
}

function csrf_token(): string
{
    configure_session();
    if (!isset($_SESSION['_csrf_token']) || !is_string($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf_token(?string $token = null): bool
{
    configure_session();
    $candidate = $token ?? ($_POST['_csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    $submitted = is_string($candidate) ? $candidate : '';
    $known = $_SESSION['_csrf_token'] ?? '';
    return is_string($known) && $known !== '' && $submitted !== '' && hash_equals($known, $submitted);
}

/** Middleware callback for state-changing routes. */
function csrf_middleware(): callable
{
    return static function (callable $next, array $params = []) {
        if (!in_array(request_method(), ['GET', 'HEAD', 'OPTIONS'], true) && !verify_csrf_token()) {
            http_response_code(403);
            echo 'Invalid or expired security token.';
            return null;
        }
        return $next($params);
    };
}

function set_flash(string $key, $message, string $type = 'success'): void
{
    configure_session();
    $_SESSION['_flash'][$key] = ['message' => $message, 'type' => $type];
}

function get_flash(string $key)
{
    configure_session();
    if (!isset($_SESSION['_flash'][$key])) return null;
    $flash = $_SESSION['_flash'][$key];
    unset($_SESSION['_flash'][$key]);
    return $flash;
}

function format_date($value, string $format = 'Y-m-d'): string
{
    $date = $value instanceof DateTimeInterface ? $value : new DateTimeImmutable((string) $value);
    return $date->format($format);
}

function format_datetime($value, string $format = 'Y-m-d H:i:s'): string
{
    return format_date($value, $format);
}

function format_currency($amount, string $currency = 'LKR'): string
{
    return $currency . ' ' . number_format((float) $amount, 2, '.', ',');
}

function slugify(string $value): string
{
    if (function_exists('iconv')) $value = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value) ?: $value;
    $value = strtolower($value);
    $value = preg_replace('/[^a-z0-9]+/', '-', $value) ?? '';
    return trim($value, '-');
}

function validate_required(array $data, array $fields): array
{
    $errors = [];
    foreach ($fields as $field) {
        if (!isset($data[$field]) || (is_string($data[$field]) && trim($data[$field]) === '')) {
            $errors[$field] = 'This field is required.';
        }
    }
    return $errors;
}

function validate_email(string $email): bool { return filter_var($email, FILTER_VALIDATE_EMAIL) !== false; }
function validate_url(string $url): bool { return filter_var($url, FILTER_VALIDATE_URL) !== false; }
function validate_phone(string $phone): bool { return (bool) preg_match('/^[+0-9().\-\s]{7,25}$/', $phone); }

function canonical_url(string $path = ''): string
{
    return site_url($path);
}

function meta_description(string $description, int $maxLength = 160): string
{
    $description = trim(preg_replace('/\s+/', ' ', strip_tags($description)) ?? '');
    if (function_exists('mb_substr')) $description = mb_substr($description, 0, $maxLength, 'UTF-8');
    else $description = substr($description, 0, $maxLength);
    return e($description);
}

/** Validate an uploaded file using server-side MIME inspection. */
function validate_upload(array $file, array $allowedMimes, array $allowedExtensions, int $maxBytes): array
{
    $errors = [];
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
        return ['file' => 'The upload did not complete successfully.'];
    }
    if (($file['size'] ?? 0) < 1 || $file['size'] > $maxBytes) $errors['size'] = 'The file size is invalid.';
    $extension = strtolower(pathinfo((string) ($file['name'] ?? ''), PATHINFO_EXTENSION));
    if (!in_array($extension, $allowedExtensions, true)) $errors['extension'] = 'This file extension is not allowed.';
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!in_array($mime, $allowedMimes, true)) $errors['mime'] = 'This file type is not allowed.';
    return $errors;
}

function store_uploaded_file(array $file, string $subdirectory, array $allowedMimes, array $allowedExtensions, int $maxBytes): string
{
    $errors = validate_upload($file, $allowedMimes, $allowedExtensions, $maxBytes);
    if ($errors) throw new InvalidArgumentException(implode(' ', $errors));
    if (!preg_match('#^[a-zA-Z0-9_-]+(?:/[a-zA-Z0-9_-]+)*$#', $subdirectory)) throw new InvalidArgumentException('Invalid upload directory.');
    $root = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'uploads';
    $targetDir = $root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $subdirectory);
    if (!is_dir($targetDir) && !mkdir($targetDir, 0755, true) && !is_dir($targetDir)) throw new RuntimeException('Upload directory is unavailable.');
    $realRoot = realpath($root);
    $realTarget = realpath($targetDir);
    if ($realRoot === false || $realTarget === false || ($realTarget !== $realRoot && strpos($realTarget, $realRoot . DIRECTORY_SEPARATOR) !== 0)) {
        throw new RuntimeException('Upload directory is outside the configured upload root.');
    }
    $extension = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
    $filename = bin2hex(random_bytes(16)) . '.' . $extension;
    if (!move_uploaded_file($file['tmp_name'], $targetDir . DIRECTORY_SEPARATOR . $filename)) throw new RuntimeException('Unable to store uploaded file.');
    return trim($subdirectory, '/') . '/' . $filename;
}

function hash_password(string $password): string
{
    return password_hash($password, PASSWORD_DEFAULT);
}

function verify_password(string $password, string $hash): bool
{
    return password_verify($password, $hash);
}

function is_authenticated(): bool { return session_get('user_id') !== null; }
function has_role(string $role): bool { return in_array($role, (array) session_get('user_roles', []), true); }
