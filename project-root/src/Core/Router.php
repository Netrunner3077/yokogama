<?php

declare(strict_types=1);

namespace App\Core;

use Closure;
use RuntimeException;

final class Router
{
    private array $routes = [];

    private array $patterns = [];

    public function get(string $path, callable $handler): void
    {
        $this->add('GET', $path, $handler);
    }

    public function post(string $path, callable $handler): void
    {
        $this->add('POST', $path, $handler);
    }

    public function put(string $path, callable $handler): void
    {
        $this->add('PUT', $path, $handler);
    }

    public function patch(string $path, callable $handler): void
    {
        $this->add('PATCH', $path, $handler);
    }

    public function delete(string $path, callable $handler): void
    {
        $this->add('DELETE', $path, $handler);
    }

    public function options(string $path, callable $handler): void
    {
        $this->add('OPTIONS', $path, $handler);
    }

    public function add(string $method, string $path, callable $handler): void
    {
        if (str_contains($path, '{')) {
            $this->patterns[$method][] = $this->compile($path, $handler);

            return;
        }

        $this->routes[$method][$path] = Closure::fromCallable($handler);
    }

    public function redirect(string $from, string $to): void
    {
        $this->routes['GET'][$from] = $to;
    }

    public function dispatch(string $uri, string $method, callable $notFound): void
    {
        [$requestPath, $query] = explode('?', $uri, 2) + [1 => ''];
        $path = rtrim($requestPath, '/') ?: '/';
        $match = $this->match($method, $path);

        if ($match === null && $method === 'HEAD') {
            $match = $this->match('GET', $path);
        }

        if ($match === null) {
            http_response_code(404);
            $notFound();

            return;
        }

        [$route, $parameters] = $match;
        $canonicalRedirect = ($method === 'GET' || $method === 'HEAD') && $path !== $requestPath;

        if (is_string($route) || $canonicalRedirect) {
            $destination = is_string($route) ? $route : $path;
            if ($query !== '' && strpbrk($query, "\r\n") === false) {
                $destination .= '?' . $query;
            }
            header('Location: ' . $destination, true, 301);

            return;
        }

        $route(...$parameters);
    }

    private function match(string $method, string $path): ?array
    {
        $route = $this->routes[$method][$path] ?? null;
        if ($route !== null) {
            return [$route, []];
        }

        foreach ($this->patterns[$method] ?? [] as $pattern) {
            if (preg_match($pattern['regex'], $path, $matches) !== 1) {
                continue;
            }

            $parameters = [];
            foreach ($pattern['names'] as $name) {
                $parameters[] = (string) $matches[$name];
            }

            return [$pattern['handler'], $parameters];
        }

        return null;
    }

    private function compile(string $path, callable $handler): array
    {
        preg_match_all('~\{([a-zA-Z_][a-zA-Z0-9_]*)\}~', $path, $matches);
        $names = $matches[1];
        if ($names === []) {
            throw new RuntimeException('Маршрут не содержит параметров.');
        }

        $regex = preg_quote($path, '~');
        $regex = preg_replace(
            '~\\\\\{([a-zA-Z_][a-zA-Z0-9_]*)\\\\\}~',
            '(?P<$1>[^/]+)',
            $regex,
        );

        if (!is_string($regex)) {
            throw new RuntimeException('Не удалось собрать маршрут.');
        }

        return [
            'regex' => '~\A' . $regex . '\z~',
            'names' => $names,
            'handler' => Closure::fromCallable($handler),
        ];
    }
}
