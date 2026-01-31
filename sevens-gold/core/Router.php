<?php
/**
 * Simple Router Class
 * Handles URL routing to controllers
 */

class Router {
    private $routes = [];
    private $notFoundCallback;

    /**
     * Add a GET route
     */
    public function get($path, $callback) {
        $this->routes['GET'][$path] = $callback;
    }

    /**
     * Add a POST route
     */
    public function post($path, $callback) {
        $this->routes['POST'][$path] = $callback;
    }

    /**
     * Add route for any method
     */
    public function any($path, $callback) {
        $this->routes['GET'][$path] = $callback;
        $this->routes['POST'][$path] = $callback;
    }

    /**
     * Set 404 handler
     */
    public function notFound($callback) {
        $this->notFoundCallback = $callback;
    }

    /**
     * Dispatch the router
     */
    public function dispatch() {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = $this->getUri();

        // Check for exact match
        if (isset($this->routes[$method][$uri])) {
            return $this->executeCallback($this->routes[$method][$uri]);
        }

        // Check for dynamic routes
        foreach ($this->routes[$method] ?? [] as $route => $callback) {
            $pattern = $this->convertToRegex($route);
            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches); // Remove full match
                return $this->executeCallback($callback, $matches);
            }
        }

        // 404 Not Found
        if ($this->notFoundCallback) {
            return $this->executeCallback($this->notFoundCallback);
        }

        http_response_code(404);
        echo "404 - Page Not Found";
    }

    /**
     * Get cleaned URI
     */
    private function getUri() {
        $uri = $_SERVER['REQUEST_URI'];

        // Remove query string
        if (($pos = strpos($uri, '?')) !== false) {
            $uri = substr($uri, 0, $pos);
        }

        // Remove base path if exists
        $basePath = dirname($_SERVER['SCRIPT_NAME']);
        if ($basePath !== '/' && strpos($uri, $basePath) === 0) {
            $uri = substr($uri, strlen($basePath));
        }

        // Ensure leading slash and remove trailing slash
        $uri = '/' . trim($uri, '/');

        return $uri === '' ? '/' : $uri;
    }

    /**
     * Convert route pattern to regex
     */
    private function convertToRegex($route) {
        // Convert {param} to named capture groups
        $pattern = preg_replace('/\{([a-zA-Z_]+)\}/', '(?P<$1>[^/]+)', $route);
        return '#^' . $pattern . '$#';
    }

    /**
     * Execute callback
     */
    private function executeCallback($callback, $params = []) {
        if (is_callable($callback)) {
            return call_user_func_array($callback, $params);
        }

        if (is_string($callback)) {
            list($controller, $method) = explode('@', $callback);
            $controllerClass = $controller . 'Controller';

            if (class_exists($controllerClass)) {
                $instance = new $controllerClass();
                if (method_exists($instance, $method)) {
                    return call_user_func_array([$instance, $method], $params);
                }
            }
        }

        throw new Exception("Invalid callback");
    }
}
