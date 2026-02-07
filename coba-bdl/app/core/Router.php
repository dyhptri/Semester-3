<?php

namespace App\Core;

class Router
{
    private $routes = [
        'GET' => [],
        'POST' => [],
    ];

    public function get($path, $callback)
    {
        $this->routes['GET'][$path] = $callback;
    }

    public function post($path, $callback)
    {
        $this->routes['POST'][$path] = $callback;
    }

    public function dispatch()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // ===========================
        // Hapus base path proyek (subfolder)
        // ===========================
        $basePath = '/coba-bdl/public'; // sesuaikan dengan subfolder proyek kamu
        if (strpos($uri, $basePath) === 0) {
            $uri = substr($uri, strlen($basePath));
        }

        // Pastikan uri selalu diawali slash
        if ($uri === '') $uri = '/';

        // ===========================
        // Cek route
        // ===========================
        if (isset($this->routes[$method][$uri])) {
            $callback = $this->routes[$method][$uri];

            if (is_array($callback)) {
                $controller = new $callback[0];
                $function   = $callback[1];
                return $controller->$function();
            }

            return call_user_func($callback);
        }

        http_response_code(404);
        echo "404 - Page Not Found";
        exit;
    }
}
