<?php

class Router
{
    private $routes = [];
    private $groupStack = [];

    /**
     * Register GET route.
     */
    public function get($uri, $action, array $middleware = [], ?string $name = null)
    {
        $this->addRoute('GET', $uri, $action, $middleware, $name);
    }

    /**
     * Register POST route.
     */
    public function post($uri, $action, array $middleware = [], ?string $name = null)
    {
        $this->addRoute('POST', $uri, $action, $middleware, $name);
    }

    /**
     * Register PUT route.
     */
    public function put($uri, $action, array $middleware = [], ?string $name = null)
    {
        $this->addRoute('PUT', $uri, $action, $middleware, $name);
    }

    /**
     * Register PATCH route.
     */
    public function patch($uri, $action, array $middleware = [], ?string $name = null)
    {
        $this->addRoute('PATCH', $uri, $action, $middleware, $name);
    }

    /**
     * Register DELETE route.
     */
    public function delete($uri, $action, array $middleware = [], ?string $name = null)
    {
        $this->addRoute('DELETE', $uri, $action, $middleware, $name);
    }

    public function head($uri, $action, array $middleware = [], ?string $name = null)
    {
        $this->addRoute('HEAD', $uri, $action, $middleware, $name);
    }

    public function options($uri, $action, array $middleware = [], ?string $name = null)
    {
        $this->addRoute('OPTIONS', $uri, $action, $middleware, $name);
    }

    /** Register a group whose prefix and middleware apply to nested routes. */
    public function group(string $prefix, callable $callback, array $middleware = []): void
    {
        $parent = end($this->groupStack) ?: ['prefix' => '', 'middleware' => []];
        $this->groupStack[] = [
            'prefix' => trim($parent['prefix'] . '/' . trim($prefix, '/'), '/'),
            'middleware' => array_merge($parent['middleware'], $middleware),
        ];
        try {
            $callback($this);
        } finally {
            array_pop($this->groupStack);
        }
    }

    /** Register any supported HTTP method. */
    public function match(array $methods, string $uri, $action, array $middleware = [], ?string $name = null): void
    {
        foreach (array_values($methods) as $index => $method) {
            $this->addRoute(strtoupper((string) $method), $uri, $action, $middleware, $index === 0 ? $name : null);
        }
    }

    public function name(string $name): self
    {
        $index = array_key_last($this->routes);
        if ($index === null) throw new LogicException('Register a route before naming it.');
        foreach ($this->routes as $route) {
            if ($route['name'] === $name) throw new LogicException('Duplicate route name: ' . $name);
        }
        $this->routes[$index]['name'] = $name;
        return $this;
    }

    /** Generate a URL from a named route; unused parameters become a query string. */
    public function url(string $name, array $parameters = []): string
    {
        foreach ($this->routes as $route) {
            if ($route['name'] !== $name) continue;
            $path = $route['uri'];
            foreach ($route['params'] as $parameter) {
                if (!array_key_exists($parameter, $parameters)) {
                    throw new InvalidArgumentException('Missing route parameter: ' . $parameter);
                }
                $path = str_replace('{' . $parameter . '}', rawurlencode((string) $parameters[$parameter]), $path);
                unset($parameters[$parameter]);
            }
            $url = site_url($path);
            return $parameters ? $url . '?' . http_build_query($parameters) : $url;
        }
        throw new InvalidArgumentException('Unknown route name: ' . $name);
    }

    public function urlFor(string $name, array $parameters = []): string
    {
        return $this->url($name, $parameters);
    }

    /**
     * Add route to collection.
     */
    private function addRoute($method, $uri, $action, array $middleware = [], ?string $name = null)
    {
        $allowed = ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'HEAD', 'OPTIONS'];
        $method = strtoupper((string) $method);
        if (!in_array($method, $allowed, true)) throw new InvalidArgumentException('Unsupported HTTP method.');
        if (!is_callable($action) && !(is_array($action) && count($action) === 2)) throw new InvalidArgumentException('Route action must be callable or a controller action.');

        $group = end($this->groupStack) ?: ['prefix' => '', 'middleware' => []];
        $uri = trim($group['prefix'] . '/' . trim((string) $uri, '/'), '/');

        $segments = ($uri === '')
            ? []
            : explode('/', $uri);

        $params = [];
        $regexSegments = [];

        foreach ($segments as $segment) {

            if (preg_match(
                '/^\{([a-zA-Z_][a-zA-Z0-9_]*)\}$/',
                $segment,
                $matches
            )) {

                $params[] = $matches[1];

                $regexSegments[] = '([^/]+)';

            } else {

                $regexSegments[] = preg_quote($segment, '#');
            }
        }

        if (count($params) !== count(array_unique($params))) {
            throw new InvalidArgumentException('Route parameter names must be unique.');
        }

        $regex = empty($segments)
            ? '#^/$#'
            : '#^/' . implode('/', $regexSegments) . '/?$#';

        if ($name !== null) {
            foreach ($this->routes as $registered) {
                if ($registered['name'] === $name) throw new LogicException('Duplicate route name: ' . $name);
            }
        }
        foreach ($this->routes as $registered) {
            $registeredPattern = preg_replace('/\{[a-zA-Z_][a-zA-Z0-9_]*\}/', '{}', $registered['uri']);
            $routePattern = preg_replace('/\{[a-zA-Z_][a-zA-Z0-9_]*\}/', '{}', $uri);
            if ($registered['method'] === $method && $registeredPattern === $routePattern) {
                throw new LogicException('Duplicate route: ' . $method . ' /' . $uri);
            }
        }
        if (in_array($method, ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
            $middleware = array_merge([csrf_middleware()], $middleware);
        }
        $this->routes[] = [
            'method' => $method,
            'uri'    => $uri,
            'regex'  => $regex,
            'params' => $params,
            'action' => $action,
            'middleware' => array_merge($group['middleware'], $middleware),
            'name' => $name,
        ];
    }

    /**
     * Dispatch current request.
     */
    public function dispatch()
    {
        $requestMethod = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));
        if (!preg_match('/^[A-Z]+$/', $requestMethod)) {
            http_response_code(400);
            echo '400 - Invalid Request Method';
            return;
        }
        if (!in_array($requestMethod, ['GET', 'HEAD', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS'], true)) {
            http_response_code(405);
            header('Allow: GET, HEAD, POST, PUT, PATCH, DELETE, OPTIONS');
            ErrorHandler::httpError(405);
            return;
        }

        $isHeadRequest = ($requestMethod === 'HEAD');

        $requestUri = $_SERVER['REQUEST_URI'] ?? '/';

        $path = parse_url($requestUri, PHP_URL_PATH);

        $path = $path ?: '/';

        // Remove application base path
        $basePath = defined('APP_BASE_PATH') ? APP_BASE_PATH : (parse_url(defined('BASE_URL') ? BASE_URL : '', PHP_URL_PATH) ?: '');
        $basePath = rtrim('/' . trim($basePath, '/'), '/');

        if ($basePath !== '/') {

            if ($path === $basePath) {

                $path = '/';

            } elseif (strpos($path, $basePath . '/') === 0) {

                $path = substr(
                    $path,
                    strlen($basePath)
                );

            }
        }

        // Normalize path
        $path = '/' . trim($path, '/');
        if ($path === '//') $path = '/';

        $pathMatched = false;
        $allowedMethods = [];

        foreach ($this->routes as $route) {

            if (!preg_match(
                $route['regex'],
                $path,
                $matches
            )) {
                continue;
            }

            $pathMatched = true;

            $allowedMethods[] = $route['method'];

            $headRouteExists = $isHeadRequest && $this->hasHeadRoute($path);
            $methodMatches = $route['method'] === $requestMethod
                || ($isHeadRequest && !$headRouteExists && $route['method'] === 'GET');
            if (!$methodMatches) {
                continue;
            }

            array_shift($matches);

            $params = [];

            foreach ($route['params'] as $index => $name) {

                $decoded = rawurldecode($matches[$index]);
                if (str_contains($decoded, '/') || str_contains($decoded, "\0")) {
                    http_response_code(400);
                    echo '400 - Invalid Route Parameter';
                    return;
                }
                $params[$name] = $decoded;
            }
            $runner = fn (array $values = []) => $this->executeAction($route['action'], array_values($values ?: $params));
            foreach (array_reverse($route['middleware']) as $middleware) {
                if (!is_callable($middleware)) throw new RuntimeException('Invalid route middleware.');
                $next = $runner;
                $runner = static fn (array $values = []) => $middleware($next, $values ?: $params);
            }
            if ($isHeadRequest) {
                ob_start();
                try {
                    $result = $runner($params);
                    if (is_string($result)) echo $result;
                } finally {
                    ob_end_clean();
                }
                return $result;
            }
            $result = $runner($params);
            if (is_string($result)) echo $result;
            return $result;
        }

        // Method not allowed
        if ($pathMatched) {

            $allowedMethods = array_unique($allowedMethods);

            if (in_array('GET', $allowedMethods, true) && !in_array('HEAD', $allowedMethods, true)) {
                $allowedMethods[] = 'HEAD';
            }

            http_response_code(405);

            header(
                'Allow: ' . implode(', ', $allowedMethods)
            );

            ErrorHandler::httpError(405);
            return;
        }

        // Route not found
        http_response_code(404);

        ErrorHandler::httpError(404);

        return;
    }

    /**
     * Execute matched route action.
     */
    private function executeAction($action, $params = [])
    {
        if (
            is_array($action) &&
            count($action) === 2 &&
            is_string($action[0])
        ) {

            $controllerClass = $action[0];

            $method = $action[1];

            if (!class_exists($controllerClass)) {
                throw new RuntimeException(
                    "Controller class not found: " . $controllerClass
                );
            }

            $controller = new $controllerClass();

            if (!is_callable([$controller, $method])) {
                throw new RuntimeException(
                    "Controller method not found: " . $method
                );
            }

            return call_user_func_array(
                [$controller, $method],
                array_values($params)
            );
        }

        if (is_callable($action)) {

            return call_user_func_array(
                $action,
                array_values($params)
            );
        }

        throw new RuntimeException(
            "Invalid route action."
        );
    }

    private function hasHeadRoute(string $path): bool
    {
        foreach ($this->routes as $route) {
            if ($route['method'] === 'HEAD' && preg_match($route['regex'], $path)) return true;
        }
        return false;
    }
}
