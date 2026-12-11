<?php

require_once dirname(__DIR__) . '/config/constants.php';
require_once dirname(__DIR__) . '/vendor/autoload.php';
ob_start();

function check(bool $condition, string $message): void
{
    if (!$condition) throw new RuntimeException('FAIL: ' . $message);
    echo "PASS: {$message}\n";
}

function dispatchSmoke(Router $router, string $method, string $uri): array
{
    $oldMethod = $_SERVER['REQUEST_METHOD'] ?? null;
    $oldUri = $_SERVER['REQUEST_URI'] ?? null;
    $_SERVER['REQUEST_METHOD'] = $method;
    $_SERVER['REQUEST_URI'] = $uri;
    http_response_code(200);
    ob_start();
    try {
        $result = $router->dispatch();
        $output = ob_get_clean();
    } catch (Throwable $exception) {
        ob_end_clean();
        throw $exception;
    } finally {
        if ($oldMethod === null) unset($_SERVER['REQUEST_METHOD']); else $_SERVER['REQUEST_METHOD'] = $oldMethod;
        if ($oldUri === null) unset($_SERVER['REQUEST_URI']); else $_SERVER['REQUEST_URI'] = $oldUri;
    }
    return [$result, $output, http_response_code()];
}

class SmokeController extends Controller
{
    public function index(): void
    {
        $this->view('tests/fixtures/smoke', ['title' => 'Rendered safely']);
    }

    public function broken(): void
    {
        $this->view('tests/fixtures/throws');
    }
}

check(function_exists('e') && function_exists('csrf_token'), 'Composer loads shared helpers');
check(e('<script>') === '&lt;script&gt;', 'HTML output is escaped');
check(site_url('/products') === rtrim(BASE_URL, '/') . '/products', 'Subdirectory URL helper');
check(validate_email('developer@example.test') && !validate_email('not-an-email'), 'Email validation');
check(slugify('Core PHP MVC') === 'core-php-mvc', 'Slug generation');

configure_session();
session_set('_smoke_value', 'ok');
check(session_get('_smoke_value') === 'ok', 'Session set/get');
$token = csrf_token();
check(verify_csrf_token($token) && !verify_csrf_token('invalid'), 'CSRF token validation');

$router = new Router();
$router->get('/items/{category}/{slug}', static fn ($category, $slug) => $category . ':' . $slug . ':' . ($_GET['ref'] ?? ''));
$router->name('items.show');
$oldGet = $_GET;
$_GET['ref'] = 'home';
$resultAndBody = dispatchSmoke($router, 'GET', APP_BASE_PATH . '/items/tools/usb%20hub?ref=home');
[$result, $routeBody] = $resultAndBody;
$_GET = $oldGet;
check($result === 'tools:usb hub:home' && $routeBody === $result, 'GET route with multiple decoded parameters and query preservation');
check($router->url('items.show', ['category' => 'tools', 'slug' => 'usb hub', 'page' => 2]) === site_url('/items/tools/usb%20hub?page=2'), 'Named route URL generation');
try {
    $router->get('/items/{type}/{slug}', static fn () => null);
    check(false, 'Conflicting dynamic route is rejected');
} catch (LogicException $exception) {
    check(true, 'Conflicting dynamic route is rejected');
}
try {
    $router->get('/another/{id}', static fn () => null, [], 'items.show');
    check(false, 'Duplicate route names are rejected');
} catch (LogicException $exception) {
    check(true, 'Duplicate route names are rejected');
}

$router->group('/admin', static function (Router $router): void {
    $router->get('/health', static fn () => 'healthy');
}, [static function (callable $next, array $params) { return $next($params); }]);
[$result] = dispatchSmoke($router, 'GET', APP_BASE_PATH . '/admin/health/');
check($result === 'healthy', 'Route groups, middleware, and trailing slash');

$_POST['_csrf_token'] = csrf_token();
$router->post('/submit', static fn () => 'posted');
[$result] = dispatchSmoke($router, 'POST', APP_BASE_PATH . '/submit');
check($result === 'posted', 'POST routing');
unset($_POST['_csrf_token']);
[, , $status] = dispatchSmoke($router, 'GET', APP_BASE_PATH . '/submit');
check($status === 405, '405 method handling');
[, $body, $status] = dispatchSmoke($router, 'GET', APP_BASE_PATH . '/missing');
check($status === 404 && str_contains($body, 'Page not found'), '404 handling and error page');
[, , $status] = dispatchSmoke($router, 'G ET', APP_BASE_PATH . '/missing');
check($status === 400, 'Invalid HTTP methods are rejected');

$headRouter = new Router();
$headRouter->get('/head', static function () { echo 'body'; });
$headRouter->head('/head', static function () { echo 'head body'; });
$headRouter->get('/head-fallback', static function () { echo 'fallback body'; });
[, $body] = dispatchSmoke($headRouter, 'HEAD', APP_BASE_PATH . '/head');
check($body === '', 'HEAD suppresses response body');
[, $body] = dispatchSmoke($headRouter, 'HEAD', APP_BASE_PATH . '/head-fallback');
check($body === '', 'HEAD falls back to GET routes');

$verbRouter = new Router();
$verbRouter->match(['PUT', 'PATCH', 'DELETE'], '/method', static fn () => 'updated');
$_POST['_csrf_token'] = csrf_token();
foreach (['PUT', 'PATCH', 'DELETE'] as $verb) {
    [$result] = dispatchSmoke($verbRouter, $verb, APP_BASE_PATH . '/method');
    check($result === 'updated', $verb . ' routing');
}
unset($_POST['_csrf_token']);
[, $csrfBody, $csrfStatus] = dispatchSmoke($router, 'POST', APP_BASE_PATH . '/submit');
check($csrfStatus === 403 && str_contains($csrfBody, 'security token'), 'State-changing routes require CSRF');

$controllerRouter = new Router();
$controllerRouter->get('/render', [SmokeController::class, 'index']);
[, $body] = dispatchSmoke($controllerRouter, 'GET', APP_BASE_PATH . '/render');
check(str_contains($body, 'Rendered safely'), 'Controller execution, view, and layout rendering');
$bufferLevel = ob_get_level();
try {
    (new SmokeController())->broken();
    check(false, 'Template exceptions are rethrown');
} catch (RuntimeException $exception) {
    check(ob_get_level() === $bufferLevel, 'View rendering cleans buffers after exceptions');
}

ob_start();
ErrorHandler::httpError(403);
$forbiddenBody = ob_get_clean();
check(http_response_code() === 403 && str_contains($forbiddenBody, 'Access denied'), '403 error page');

$temporaryLog = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'smart-tech-smoke-' . bin2hex(random_bytes(6)) . '.log';
putenv('APP_LOG_PATH=' . $temporaryLog);
ErrorHandler::log('smoke log marker');
check(is_file($temporaryLog) && str_contains((string) file_get_contents($temporaryLog), 'smoke log marker'), 'Error logging');
unlink($temporaryLog);

$exceptionLog = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'smart-tech-exception-' . bin2hex(random_bytes(6)) . '.log';
$descriptors = [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']];
$process = proc_open([PHP_BINARY, __DIR__ . '/exception_probe.php'], $descriptors, $pipes, null, ['APP_LOG_PATH' => $exceptionLog]);
if (!is_resource($process)) throw new RuntimeException('Unable to start exception probe.');
fclose($pipes[0]);
$exceptionOutput = stream_get_contents($pipes[1]);
$exceptionError = stream_get_contents($pipes[2]);
fclose($pipes[1]);
fclose($pipes[2]);
$exceptionExit = proc_close($process);
check($exceptionExit === 0 && str_contains($exceptionOutput, 'Something went wrong') && !str_contains($exceptionOutput, 'private exception probe marker'), 'Uncaught exception renders a generic 500 page');
check(is_file($exceptionLog) && str_contains((string) file_get_contents($exceptionLog), 'private exception probe marker'), 'Uncaught exception is logged privately');
if (is_file($exceptionLog)) unlink($exceptionLog);
putenv('APP_LOG_PATH');

$uploadErrors = validate_upload([], ['image/png'], ['png'], 1024);
check(isset($uploadErrors['file']), 'Upload validation rejects missing files safely');

if (getenv('RUN_DATABASE_TESTS') === '1') {
    check((int) Database::fetch('SELECT ? AS value', [1])['value'] === 1, 'PDO prepared query and fetch');
    Database::query('CREATE TEMPORARY TABLE mvc_architecture_smoke (id INT AUTO_INCREMENT PRIMARY KEY, value VARCHAR(32))');
    check(Database::execute('INSERT INTO mvc_architecture_smoke (value) VALUES (?)', ['ok']) === 1, 'PDO execute and insert');
    check((int) Database::lastInsertId() > 0, 'PDO last inserted ID');
    check(Database::fetchAll('SELECT value FROM mvc_architecture_smoke WHERE value = ?', ['ok'])[0]['value'] === 'ok', 'PDO fetch all');
    Database::beginTransaction();
    check(Database::commit(), 'PDO transaction commit');
    Database::beginTransaction();
    check(Database::rollback(), 'PDO transaction rollback');
} else {
    echo "SKIP: database checks (set RUN_DATABASE_TESTS=1 to enable)\n";
}

destroy_session();
echo "Smoke checks complete.\n";
$suiteOutput = ob_get_clean();
fwrite(STDOUT, $suiteOutput);
