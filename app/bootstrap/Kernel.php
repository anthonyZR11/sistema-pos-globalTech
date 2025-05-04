<?php

namespace App\Bootstrap;

use Illuminate\Http\Request;
use Illuminate\Routing\Router;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class Kernel
{
    public static function handle(Router $router): void
    {
        $request = Request::capture();

        try {
            $response = $router->dispatch($request);
            $response->send();
        } catch (NotFoundHttpException $e) {
            http_response_code(404);
            include __DIR__ . '/../View/pageErrorLogin.php';
        } catch (Throwable $e) {
            http_response_code(500);
            echo "<h1>Error interno del servidor</h1><pre>{$e}</pre>";
        }
    }
}
