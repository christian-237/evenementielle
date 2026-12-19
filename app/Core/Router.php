<?php
namespace App\Core;

class Router {
    private $routes = [];
    private $middlewares = [];

    /**
     * Ajouter une route
     */
    public function add($method, $path, $controller, $action, $middleware = []) {
        $route = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<\1>[a-zA-Z0-9_-]+)', $path);
        $route = '#^' . $route . '$#';

        $this->routes[] = [
            'method'     => $method,
            'path'       => $route,
            'controller' => $controller,
            'action'     => $action,
            'middleware'  => $middleware
        ];
    }

    /**
     * Enregistrer un middleware global
     */
    public function registerMiddleware($name, $callable) {
        $this->middlewares[$name] = $callable;
    }

    /**
     * Dispatcher la requête
     */
    public function dispatch($method, $uri) {
        $uri = parse_url($uri, PHP_URL_PATH);
        $baseFolder = BASE_URL;
        if ($baseFolder !== '' && strpos($uri, $baseFolder) === 0) {
            $uri = substr($uri, strlen($baseFolder));
        }
        if (empty($uri) || $uri === '/') $uri = '/';

        foreach ($this->routes as $route) {
            if ($route['method'] === $method && preg_match($route['path'], $uri, $matches)) {
                
                // Exécuter les middlewares
                foreach ($route['middleware'] as $mw) {
                    if (isset($this->middlewares[$mw])) {
                        $result = call_user_func($this->middlewares[$mw]);
                        if ($result === false) return;
                    }
                }

                $controllerName = "App\\Controllers\\" . $route['controller'];
                $actionName = $route['action'];

                if (class_exists($controllerName)) {
                    $controller = new $controllerName();
                    if (method_exists($controller, $actionName)) {
                        $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                        call_user_func_array([$controller, $actionName], array_values($params));
                        return;
                    }
                }

                // Controller ou action non trouvé
                $this->error500("Contrôleur ou action introuvable : {$controllerName}@{$actionName}");
                return;
            }
        }

        $this->error404();
    }

    private function error404() {
        header("HTTP/1.0 404 Not Found");
        if (file_exists(__DIR__ . '/../../views/errors/404.php')) {
            require __DIR__ . '/../../views/errors/404.php';
        } else {
            echo "<h1>404 - Page non trouvée</h1><p>Désolé, la page demandée n'existe pas.</p>";
        }
    }

    private function error500($message = '') {
        header("HTTP/1.0 500 Internal Server Error");
        error_log("Router Error: " . $message);
        echo "<h1>500 - Erreur serveur</h1><p>Une erreur interne est survenue.</p>";
    }
}
