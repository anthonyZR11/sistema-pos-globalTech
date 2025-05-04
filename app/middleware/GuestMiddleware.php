<?php

namespace App\Middleware;

use Closure;

class GuestMiddleware
{
    public function handle($request, Closure $next)
    {
        // Si el usuario ya está autenticado (tiene JWT en la cookie), redirigir al home
        if (isset($_COOKIE['jwt'])) {
            header("Location: /home");
            exit();
        }

        // Si no está autenticado, continuar con la solicitud (permitir acceder al login)
        return $next($request);
    }
}
