<?php

namespace App\Middleware;

use Closure;
use Exception;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class AuthMiddleware
{
  // Método predeterminado que se llama automáticamente
  public function handle($request, Closure $next)
  {
    $header = getallheaders()['Authorization'] ?? null;
    $header = str_replace('Bearer ', '', $header);
    $token = (!empty($header)) ? $header : $_COOKIE['jwt'] ?? null;

    if ($request->is('api/*')) {
      header('Content-Type: application/json');

      if (empty($token)) {
        http_response_code(401);
        echo json_encode(['error' => 'Token not provided']);
        exit();
      }

      try {
        // Decodificar el JWT
        $decoded = JWT::decode($token, new Key($_ENV['JWT_SECRET'], 'HS256'));

        $_POST["jwt_user"] = $decoded;
        return $next($request);
      } catch (Exception $e) {
        var_dump($e->getMessage());
        http_response_code(401);
        echo json_encode(['error' => 'Invalid or expired token'], 401);
        exit();
      }
    } else {
      if (empty($token)) {
        header("Location: /login");
        exit();
      }

      // Verificar si la cookie 'jwt' está presente
      try {
        $decoded = JWT::decode($token, new Key($_ENV['JWT_SECRET'], 'HS256'));
        $_POST["jwt_user"] = $decoded;
        return $next($request);
      } catch (Exception $e) {
        header("Location: /login");
        exit();
      }
    }
  }
}
