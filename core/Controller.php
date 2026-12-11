<?php

class Controller
{
    /**
     * Render a view.
     */
    protected function view($view, $data = [], $useLayout = true)
    {
        $view = trim($view, '/');

        // Prevent directory traversal
        if (
            $view === '' ||
            str_contains($view, '..') ||
            !preg_match('/^[a-zA-Z0-9_\/-]+$/', $view)
        ) {
            throw new InvalidArgumentException("Invalid view path.");
        }

        $viewPath = __DIR__ . '/../views/' . $view . '.php';

        if (!is_file($viewPath)) {
            throw new RuntimeException("View not found: " . $view);
        }

        if (!is_array($data)) throw new InvalidArgumentException('View data must be an array.');
        $content = $this->captureView($viewPath, $data);

        if (!$useLayout) {
            echo $content;
            return;
        }

        // Common layout files
        $header = __DIR__ . '/../views/layouts/header.php';
        $navigation = __DIR__ . '/../views/layouts/navigation.php';
        $footer = __DIR__ . '/../views/layouts/footer.php';

        if (
            !is_file($header) ||
            !is_file($navigation) ||
            !is_file($footer)
        ) {
            throw new RuntimeException("Website layout files are missing.");
        }

        $layoutData = array_merge($data, ['content' => $content]);
        echo $this->captureView($header, $layoutData);
        echo $this->captureView($navigation, $layoutData);
        echo $content;
        echo $this->captureView($footer, $layoutData);
    }

    /** Include a PHP template in an isolated scope and always restore buffers. */
    private function captureView(string $path, array $data): string
    {
        $level = ob_get_level();
        ob_start();
        try {
            (static function (string $__path, array $__data): void {
                extract($__data, EXTR_SKIP);
                require $__path;
            })($path, $data);
            return (string) ob_get_clean();
        } catch (Throwable $exception) {
            while (ob_get_level() > $level) ob_end_clean();
            throw $exception;
        }
    }

    /**
     * Render a partial view.
     */
    protected function partial($view, $data = [])
    {
        $this->view($view, $data, false);
    }

    /**
     * Redirect to another URL.
     */
    protected function redirect($url, $statusCode = 302)
    {
        if (headers_sent()) {
            throw new RuntimeException("Headers already sent.");
        }

        if (
            !in_array($statusCode, [301, 302, 303, 307, 308], true)
        ) {
            throw new InvalidArgumentException("Invalid redirect status.");
        }

        $target = site_url((string) $url);
        header('Location: ' . str_replace(["\r", "\n"], '', $target), true, $statusCode);
        exit;
    }

    /**
     * Return JSON response.
     */
    protected function json($data, $statusCode = 200)
    {
        if (headers_sent()) throw new RuntimeException('Cannot send JSON after response output.');
        if ($statusCode < 100 || $statusCode > 599) throw new InvalidArgumentException('Invalid HTTP status code.');
        http_response_code($statusCode);

        header('Content-Type: application/json; charset=utf-8');

        echo json_encode(
            $data,
            JSON_UNESCAPED_UNICODE |
            JSON_UNESCAPED_SLASHES |
            JSON_THROW_ON_ERROR
        );

        exit;
    }

    /**
     * Return a 404 response.
     */
    protected function notFound()
    {
        ErrorHandler::httpError(404);
        exit;
    }

    /**
     * Return a 403 response.
     */
    protected function forbidden()
    {
        ErrorHandler::httpError(403);
        exit;
    }

    /**
     * Return a custom HTTP error response.
     */
    protected function abort($statusCode, $message = '')
    {
        if (!is_int($statusCode) || $statusCode < 400 || $statusCode > 599) {
            throw new InvalidArgumentException('Invalid HTTP error status.');
        }
        if (in_array($statusCode, [403, 404, 405, 500], true)) {
            ErrorHandler::httpError($statusCode);
        } else {
            http_response_code($statusCode);
            echo e($statusCode >= 500 ? 'Something went wrong.' : ($message ?: 'An error occurred.'));
        }
        exit;
    }

    protected function status(int $statusCode): void
    {
        if ($statusCode < 100 || $statusCode > 599) throw new InvalidArgumentException('Invalid HTTP status.');
        http_response_code($statusCode);
    }

    protected function response(string $body = '', int $statusCode = 200, array $headers = []): void
    {
        $this->status($statusCode);
        foreach ($headers as $name => $value) {
            if (!preg_match('/^[A-Za-z0-9-]+$/', (string) $name)) throw new InvalidArgumentException('Invalid response header.');
            header($name . ': ' . str_replace(["\r", "\n"], '', (string) $value));
        }
        echo $body;
    }
}
