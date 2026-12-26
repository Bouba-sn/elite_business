<?php

declare(strict_types=1);

namespace App\Core;

use Closure;

/**
 * Router with {param} placeholders, groups, prefixes and middleware.
 */
final class Router
{
    private array $routes = [];
    private array $groupStack = [];
    private array $named = [];
    private static ?Router $instance = null;

    /** @var array<string, class-string> */
    private array $middlewareAliases = [];

    public function __construct()
    {
        self::$instance = $this;
    }

    public static function instance(): self
    {
        return self::$instance ??= new self();
    }

    public function aliasMiddleware(array $aliases): void
    {
        $this->middlewareAliases = array_merge($this->middlewareAliases, $aliases);
    }

    public function get(string $path, array|Closure $action, ?string $name = null): self
    {
        return $this->add(['GET', 'HEAD'], $path, $action, $name);
    }

    public function post(string $path, array|Closure $action, ?string $name = null): self
    {
        return $this->add(['POST'], $path, $action, $name);
    }

    public function put(string $path, array|Closure $action, ?string $name = null): self
    {
        return $this->add(['PUT'], $path, $action, $name);
    }

    public function delete(string $path, array|Closure $action, ?string $name = null): self
    {
        return $this->add(['DELETE'], $path, $action, $name);
    }

    public function group(array $attributes, Closure $callback): void
    {
        $this->groupStack[] = $attributes;
        $callback($this);
        array_pop($this->groupStack);
    }

    private function add(array $methods, string $path, array|Closure $action, ?string $name): self
    {
        $prefix = '';
        $middleware = [];
        foreach ($this->groupStack as $g) {
            $prefix .= '/' . trim($g['prefix'] ?? '', '/');
            $middleware = array_merge($middleware, (array) ($g['middleware'] ?? []));
        }
        $full = '/' . trim($prefix . '/' . trim($path, '/'), '/');
        $full = preg_replace('#/+#', '/', $full);

        $regex = '#^' . preg_replace_callback('#\{(\w+)(\?)?\}#', static function ($m) {
            return isset($m[2]) && $m[2] === '?' ? '(?:(?P<' . $m[1] . '>[^/]+))?' : '(?P<' . $m[1] . '>[^/]+)';
        }, $full) . '$#u';

        $route = compact('methods', 'full', 'regex', 'action', 'middleware', 'name');
        $this->routes[] = $route;
        if ($name) {
            $this->named[$name] = $full;
        }
        return $this;
    }

    public function urlFor(string $name, array $params = []): string
    {
        $path = $this->named[$name] ?? null;
        if ($path === null) {
            throw new \InvalidArgumentException("Route [$name] introuvable.");
        }
        $queryParams = [];
        foreach ($params as $k => $v) {
            $placeholder = '{' . $k . '}';
            $optionalPlaceholder = '{' . $k . '?}';
            if (str_contains($path, $placeholder) || str_contains($path, $optionalPlaceholder)) {
                $path = str_replace([$placeholder, $optionalPlaceholder], rawurlencode((string) $v), $path);
            } else {
                if ($v !== null && $v !== '') {
                    $queryParams[$k] = $v;
                }
            }
        }
        $path = preg_replace('#/\{\w+\?\}#', '', $path);
        if (!empty($queryParams)) {
            $path .= (str_contains($path, '?') ? '&' : '?') . http_build_query($queryParams);
        }
        return $path;
    }

    public function dispatch(Request $request): Response
    {
        $method = $request->method();
        $path = $request->path();
        $allowed = false;

        foreach ($this->routes as $route) {
            if (!preg_match($route['regex'], $path, $m)) {
                continue;
            }
            if (!in_array($method, $route['methods'], true)) {
                $allowed = true;
                continue;
            }
            $params = array_filter($m, 'is_string', ARRAY_FILTER_USE_KEY);
            $request->setParams($params);

            $core = function (Request $req) use ($route, $params): Response {
                return $this->callAction($route['action'], $req, $params);
            };

            return $this->runMiddleware($route['middleware'], $request, $core);
        }

        if ($allowed) {
            throw new HttpException(405, 'Méthode non autorisée.');
        }
        throw new HttpException(404, 'Page introuvable.');
    }

    private function runMiddleware(array $middleware, Request $request, Closure $core): Response
    {
        $pipeline = array_reduce(
            array_reverse($middleware),
            function (Closure $next, string $mw): Closure {
                return function (Request $req) use ($next, $mw): Response {
                    [$alias, $arg] = array_pad(explode(':', $mw, 2), 2, null);
                    $class = $this->middlewareAliases[$alias] ?? $alias;
                    return (new $class())->handle($req, $next, $arg);
                };
            },
            $core
        );
        return $pipeline($request);
    }

    private function callAction(array|Closure $action, Request $request, array $params): Response
    {
        $paramValues = array_values($params);
        $args = [$request];

        try {
            $ref = $action instanceof Closure
                ? new \ReflectionFunction($action)
                : new \ReflectionMethod($action[0], $action[1]);

            $reflectionParams = array_slice($ref->getParameters(), 1); // skip $request
            foreach ($reflectionParams as $index => $param) {
                $val = $paramValues[$index] ?? null;
                $type = $param->getType();
                if ($type instanceof \ReflectionNamedType && $type->getName() === 'int' && is_numeric($val)) {
                    $args[] = (int) $val;
                } else {
                    $args[] = $val;
                }
            }
        } catch (\Throwable) {
            $args = array_merge([$request], $paramValues);
        }

        if ($action instanceof Closure) {
            $result = $action(...$args);
        } else {
            [$class, $method] = $action;
            $result = (new $class())->$method(...$args);
        }
        if ($result instanceof Response) {
            return $result;
        }
        if (is_array($result)) {
            return Response::json($result);
        }
        return Response::html((string) $result);
    }
}
