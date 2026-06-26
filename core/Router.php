<?php
// ============================================================
// IMMO HOME - Routeur MVC (WAMP compatible)
// ============================================================

class Router {
    private array $routes = [];

    public function add(string $method, string $path, string $controller, string $action): void {
        $this->routes[] = compact('method', 'path', 'controller', 'action');
    }

    public function get(string $path, string $controller, string $action): void {
        $this->add('GET', $path, $controller, $action);
    }

    public function post(string $path, string $controller, string $action): void {
        $this->add('POST', $path, $controller, $action);
    }

    public function dispatch(): void {
        $requestMethod = $_SERVER['REQUEST_METHOD'];

        // URI complète sans query string
        $requestUri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

        // Dossier du script : /immo_home/public ou /immo_home/public/index.php
        $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
        // scriptDir = /immo_home/public

        // Retirer le préfixe du dossier
        if ($scriptDir !== '/' && strpos($requestUri, $scriptDir) === 0) {
            $requestUri = substr($requestUri, strlen($scriptDir));
        }

        // Retirer /index.php s'il est dans l'URI
        $requestUri = preg_replace('#^/index\.php#', '', $requestUri);

        // Normaliser
        if (empty($requestUri) || $requestUri === '') {
            $requestUri = '/';
        }
        if ($requestUri[0] !== '/') {
            $requestUri = '/' . $requestUri;
        }

        // Chercher une route
        foreach ($this->routes as $route) {
            $pattern = $this->buildPattern($route['path']);
            if ($route['method'] === $requestMethod && preg_match($pattern, $requestUri, $matches)) {
                array_shift($matches);
                preg_match_all('/\{(\w+)\}/', $route['path'], $paramNames);
                foreach ($paramNames[1] as $i => $name) {
                    $_GET[$name] = $matches[$i] ?? null;
                }

                $controllerFile = ROOT . '/controllers/' . $route['controller'] . '.php';
                if (file_exists($controllerFile)) {
                    require_once $controllerFile;
                    $ctrl = new $route['controller']();
                    $ctrl->{$route['action']}();
                    return;
                } else {
                    http_response_code(500);
                    die('<h2 style="font-family:monospace;color:red;">Contrôleur introuvable :</h2><code>' . htmlspecialchars($controllerFile) . '</code>');
                }
            }
        }

        // 404
        http_response_code(404);
        $view404 = ROOT . '/views/shared/404.php';
        if (file_exists($view404)) {
            require_once $view404;
        } else {
            echo '<h1>404 - Page introuvable</h1><a href="' . BASE_URL . '">Accueil</a>';
        }
    }

    private function buildPattern(string $path): string {
        $pattern = preg_replace('/\{(\w+)\}/', '([^/]+)', $path);
        return '#^' . $pattern . '/?$#';
    }
}
