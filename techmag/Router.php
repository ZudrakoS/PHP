<?php

class Router {
    private $routes = [];
    
    public function get($path, $callback) {
        $this->routes['GET'][$path] = $callback;
    }
    
    public function post($path, $callback) {
        $this->routes['POST'][$path] = $callback;
    }
    
    public function put($path, $callback) {
        $this->routes['PUT'][$path] = $callback;
    }
    
    public function delete($path, $callback) {
        $this->routes['DELETE'][$path] = $callback;
    }
    
    public function resolve() {
        $method = $_SERVER['REQUEST_METHOD'];
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        
        // Удаляем завершающий слеш, если он есть (кроме корневого пути)
        if ($path !== '/' && substr($path, -1) === '/') {
            $path = rtrim($path, '/');
        }
        
        // Проверяем точное совпадение
        if (isset($this->routes[$method][$path])) {
            return $this->executeCallback($this->routes[$method][$path]);
        }
        
        // Проверяем маршруты с параметрами
        foreach ($this->routes[$method] ?? [] as $route => $callback) {
            $pattern = preg_replace('/\{[^}]+\}/', '([^/]+)', $route);
            $pattern = '#^' . $pattern . '$#';
            
            if (preg_match($pattern, $path, $matches)) {
                array_shift($matches); // Удаляем полное совпадение
                return $this->executeCallback($callback, $matches);
            }
        }
        
        // 404 - страница не найдена
        http_response_code(404);
        echo "404 - Страница не найдена";
    }
    
    private function executeCallback($callback, $params = []) {
        if (is_string($callback)) {
            // Формат: 'ControllerName@methodName'
            list($controller, $method) = explode('@', $callback);
            $controllerClass = $controller;
            
            if (class_exists($controllerClass)) {
                $controllerInstance = new $controllerClass();
                if (method_exists($controllerInstance, $method)) {
                    return call_user_func_array([$controllerInstance, $method], $params);
                }
            }
        } elseif (is_callable($callback)) {
            return call_user_func_array($callback, $params);
        }
        
        throw new Exception("Невозможно выполнить callback для маршрута");
    }
}
