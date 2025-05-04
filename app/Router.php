<?php

namespace App;

use App\Config\Connection;

require_once __DIR__ . "/../vendor/autoload.php";

class Router
{
  private $routes = [];
  private $middleware = [];

  public function get($uri, $controller, $middleware = null): void
  {
    $this->routes['GET'][$uri] = [
      'controller' => $controller,
      'middleware' => $middleware  // Asociar middleware específico
    ];
  }

  public static function authMiddleware()
  {
    session_start(); // Iniciar la sesión para acceder a $_SESSION

    if (!isset($_SESSION['user_id'])) {
      // Si no está autenticado y la ruta no es '/login', redirigir al login
      if ($_SERVER['REQUEST_URI'] !== '/login') {  // Asegurarse de no redirigir al login si ya estamos en /login
          header('Location: /login');  // Redirigir al login
          exit; // Detener la ejecución después de la redirección
      }
  }

    return true; // Si está autenticado, permitir continuar con la ejecución de la ruta
  }

  // Añadir middleware global (para todas las rutas)
  public function addMiddleware($middleware): void
  {
    $this->middleware[] = $middleware;  // Guardar middleware global
  }

  private function handledWebRoutes($uri, $method)
  {

    // Ejecutar el middleware global primero
    foreach ($this->middleware as $middleware) {
      if (!$middleware()) {
        // Si algún middleware global falla, no se ejecuta la ruta
        return;
      }
    }

    if (isset($this->routes[$method][$uri])) {
      $route = $this->routes[$method][$uri];
      $controller = $route['controller'];
      $middleware = $route['middleware'];

      // Si hay un middleware específico para esta ruta, ejecutarlo
      if ($middleware) {
        if (!$middleware()) {
          // Si el middleware específico falla (por ejemplo, usuario no autenticado), no se ejecuta la ruta
          return;
        }
      }

      [$controllerName, $actionName] = explode('@', $controller);

      $controllerName = "App\\Controller\\$controllerName";
      $controller = new $controllerName(Connection::getInstance()->getConnection());
      $controller->$actionName();
    } else {
      echo "Ruta web no encontrada";  // Ruta no encontrada en la API
    }
  }

  public function dispatch()
  {
    $uri = $_SERVER['REQUEST_URI'];  // Obtener la URI solicitada
    $method = $_SERVER['REQUEST_METHOD'];  // Obtener el método HTTP

    $this->handledWebRoutes($uri, $method);
  }
}
