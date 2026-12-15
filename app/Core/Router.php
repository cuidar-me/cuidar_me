<?php
class Router {
    private array $routes = ['GET' => [], 'POST' => []];

    public function get(string $path, string $action): void  { $this->add('GET', $path, $action); }
    public function post(string $path, string $action): void { $this->add('POST', $path, $action); }

    private function add(string $method, string $path, string $action): void {
        $pattern = preg_replace('#\{[a-zA-Z_]+\}#', '([0-9a-zA-Z-]+)', $path);
        $this->routes[$method][$pattern] = $action;
    }

    public function dispatch(string $url): void {
        $url = '/' . trim($url, '/');
        $method = $_SERVER['REQUEST_METHOD'];

        foreach ($this->routes[$method] ?? [] as $pattern => $action) {
            if (preg_match('#^' . $pattern . '$#', $url, $matches)) {
                array_shift($matches);
                [$controller, $methodName] = explode('@', $action);
                $instance = new $controller();
                $instance->$methodName(...$matches);
                return;
            }
        }
        http_response_code(404);
        echo "404 - Página não encontrada";
    }
}