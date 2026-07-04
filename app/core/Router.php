<?php

/**
 * Router
 * Minimal, dependency-free router: register routes with method + path
 * pattern (supports {param} placeholders), then dispatch the current
 * request to a [ControllerClass, 'method'] callable.
 */
class Router
{
    private array $routes = [];

    public function get(string $path, array $handler): void
    {
        $this->routes['GET'][] = ['path' => $path, 'handler' => $handler];
    }

    public function post(string $path, array $handler): void
    {
        $this->routes['POST'][] = ['path' => $path, 'handler' => $handler];
    }

    public function dispatch(string $method, string $uri): void
    {
        $uri = parse_url($uri, PHP_URL_PATH);
        $uri = rtrim($uri, '/');
        if ($uri === '') $uri = '/';

        // Strip the base path (e.g. /clearance-system/public) if present.
        $base = rtrim($GLOBALS['BASE_URL'] ?? '', '/');
        if ($base !== '' && strpos($uri, $base) === 0) {
            $uri = substr($uri, strlen($base));
            if ($uri === '') $uri = '/';
        }

        $candidates = $this->routes[$method] ?? [];

        foreach ($candidates as $route) {
            $pattern = preg_replace('#\{[a-zA-Z_]+\}#', '([^/]+)', $route['path']);
            $pattern = '#^' . $pattern . '$#';

            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches);
                [$class, $methodName] = $route['handler'];
                $controller = new $class();
                call_user_func_array([$controller, $methodName], $matches);
                return;
            }
        }

        http_response_code(404);
        include __DIR__ . '/../views/errors/404.php';
    }
}
