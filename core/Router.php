<?php

namespace Core;

class Router
{
    private array $routes = ['GET' => [], 'POST' => []];
    private string $prefix = '';
    private array $middleware = [];
    private array $middlewareAliases = [
        'auth' => \App\Middleware\AuthMiddleware::class,
    ];

    public function get(string $uri, string|array $action): void
    {
        $this->add('GET', $uri, $action);
    }

    public function post(string $uri, string|array $action): void
    {
        $this->add('POST', $uri, $action);
    }

    public function group(array $attributes, callable $callback): void
    {
        $previousPrefix = $this->prefix;
        $previousMiddleware = $this->middleware;

        $this->prefix .= '/' . trim($attributes['prefix'] ?? '', '/');
        $this->prefix = '/' . trim($this->prefix, '/');
        $this->middleware = array_merge($this->middleware, (array)($attributes['middleware'] ?? []));

        $callback($this);

        $this->prefix = $previousPrefix;
        $this->middleware = $previousMiddleware;
    }

    private function add(string $method, string $uri, string|array $action): void
    {
        $uri = '/' . trim(trim($this->prefix, '/') . '/' . trim($uri, '/'), '/');
        $uri = $uri === '/' ? '/' : rtrim($uri, '/');
        $pattern = preg_replace_callback('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', function (array $matches): string {
            $name = $matches[1];
            $constraint = $name === 'id' ? '\d+' : '[^/]+';
            return "(?P<{$name}>{$constraint})";
        }, $uri);

        $this->routes[$method][] = [
            'uri' => $uri,
            'pattern' => '#^' . $pattern . '$#',
            'action' => $action,
            'middleware' => $this->middleware,
        ];
    }

    public function dispatch(string $method, string $uri): void
    {
        if (!isset($this->routes[$method])) {
            render_error(405, 'Method not allowed', 'This request method is not supported for the selected page.');
            return;
        }

        $path = parse_url($uri, PHP_URL_PATH) ?: '/';
        $scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
        if ($scriptDir && $scriptDir !== '/' && str_starts_with($path, $scriptDir)) {
            $path = substr($path, strlen($scriptDir)) ?: '/';
        }
        $path = '/' . trim($path, '/');
        $path = $path === '/' ? '/' : rtrim($path, '/');

        foreach ($this->routes[$method] ?? [] as $route) {
            if (!preg_match($route['pattern'], $path, $matches)) {
                continue;
            }

            $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
            $this->runMiddleware($route['middleware']);
            $this->callAction($route['action'], $params);
            return;
        }

        render_error(404, 'Page not found', 'The page you are looking for does not exist or has been moved.');
    }

    private function runMiddleware(array $middleware): void
    {
        foreach ($middleware as $name) {
            $class = $this->middlewareAliases[$name] ?? null;
            if (!$class || !class_exists($class)) {
                render_error(500, 'Middleware missing', "The '{$name}' middleware is not registered.");
                exit;
            }

            (new $class())->handle();
        }
    }

    private function callAction(string|array $action, array $params): void
    {
        if (is_string($action)) {
            [$controller, $method] = explode('@', $action);
            $controller = 'App\\Controllers\\' . $controller;
            if (!class_exists($controller) || !method_exists($controller, $method)) {
                render_error(500, 'Route action missing', 'The controller action for this route is not available.');
                exit;
            }
            $instance = new $controller();
            $instance->{$method}(...array_values($params));
            return;
        }

        $action(...array_values($params));
    }
}
