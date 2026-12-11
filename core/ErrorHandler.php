<?php

class ErrorHandler
{
    /**
     * Register application error handlers.
     */
    public static function register(): void
    {
        error_reporting(E_ALL);

        ini_set('display_errors', '0');
        ini_set('log_errors', '1');

        set_error_handler([self::class, 'handleError']);

        set_exception_handler([self::class, 'handleException']);

        register_shutdown_function([self::class, 'handleShutdown']);
    }

    /**
     * Handle PHP errors.
     */
    public static function handleError($severity, $message, $file, $line): bool
    {
        if (!(error_reporting() & $severity)) {
            return false;
        }

        throw new ErrorException(
            $message,
            0,
            $severity,
            $file,
            $line
        );
    }

    /**
     * Handle uncaught exceptions.
     */
    public static function handleException(Throwable $exception): void
    {
        self::log(get_class($exception) . ': ' . $exception->getMessage(), $exception);
        self::renderErrorPage(500);
    }

    /**
     * Handle fatal shutdown errors.
     */
    public static function handleShutdown()
    {
        $error = error_get_last();

        if ($error !== null) {

            $fatalErrors = [
                E_ERROR,
                E_PARSE,
                E_CORE_ERROR,
                E_COMPILE_ERROR,
                E_USER_ERROR,
                E_RECOVERABLE_ERROR,
            ];

            if (in_array($error['type'], $fatalErrors, true)) {

                self::writeLog(sprintf('%s in %s:%d', $error['message'], $error['file'], $error['line']));
                self::renderErrorPage(500);
            }
        }
    }

    /**
     * Write errors to application log.
     */
    public static function log(string $message, ?Throwable $exception = null): void
    {
        if ($exception !== null) {
            $message .= ' | ' . get_class($exception) . ': ' . $exception->getMessage()
                . ' in ' . $exception->getFile() . ':' . $exception->getLine();
            if (defined('APP_DEBUG') && APP_DEBUG) $message .= ' | ' . $exception->getTraceAsString();
        }
        self::writeLog($message);
    }

    private static function writeLog(string $message): void
    {
        $logFile = getenv('APP_LOG_PATH') ?: (__DIR__ . '/../storage/logs/app.log');
        $logDirectory = dirname($logFile);

        if (!is_dir($logDirectory)) {
            @mkdir($logDirectory, 0750, true);
        }

        $message = str_replace(["\r", "\n"], ' ', $message);
        @file_put_contents($logFile, '[' . date('c') . '] ' . $message . PHP_EOL, FILE_APPEND | LOCK_EX);
    }

    /** Render a safe HTTP error page for router/controller errors. */
    public static function httpError(int $statusCode): void
    {
        $statusCode = in_array($statusCode, [403, 404, 405], true) ? $statusCode : 500;
        self::renderErrorPage($statusCode);
    }

    /**
     * Display application error page.
     */
    private static function renderErrorPage($statusCode)
    {
        if (headers_sent()) {
            exit;
        }

        http_response_code($statusCode);

        $errorPage = __DIR__ . '/../' . $statusCode . '.php';
        if ($statusCode === 404 && !is_file($errorPage)) $errorPage = __DIR__ . '/../404.php';

        if (file_exists($errorPage)) {
            require $errorPage;
        } else {
            $messages = [403 => 'Access denied.', 404 => 'Page not found.', 405 => 'Method not allowed.'];
            echo $messages[$statusCode] ?? 'Something went wrong. Please try again later.';
        }
        if ($statusCode === 500) exit;
    }
}
