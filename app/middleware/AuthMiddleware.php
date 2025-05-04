<?php

namespace App\Middleware;

use Closure;
use Exception;
use Firebase\JWT\JWT;
USE Dotenv\Dotenv;
use Firebase\JWT\Key;

class AuthMiddleware
{
    // Método predeterminado que se llama automáticamente
    public function handle($request, Closure $next)
    {
        // Verificar si la cookie 'jwt' está presente
        if (isset($_COOKIE['jwt'])) {
            $jwt = $_COOKIE['jwt'];
            try {
                // Decodificar el JWT
                $decoded = JWT::decode($jwt, new Key($_ENV['JWT_SECRET'], 'HS256'));

                // Agregar los datos decodificados al request
                $_POST["jwt_user"] = $decoded;

                // Continuar con la solicitud
                return $next($request);
            } catch (Exception $e) {
                echo json_encode(['error' => 'Invalid or expired token'], 401);
            }
        }else{
          header("Location: /login");
          exit();
        }
    }
}
