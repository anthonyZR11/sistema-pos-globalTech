<?php

use App\Controller\ErrorController;
use App\Controller\HomeController;
use App\Controller\LoginController;
use App\Controller\LogoutController;
use App\Controller\UserController;
use App\Middleware\AuthMiddleware;
use App\Middleware\GuestMiddleware;

/**
 * Las rutas usan el objeto $router que ya está definido en index.php
 * y que se pasa como contexto compartido al requerir este archivo.
 */

$router->get('/login', [LoginController::class, 'index'])->middleware([
  GuestMiddleware::class
]);

$router->group(['middleware' => [AuthMiddleware::class]], function ($router) {
  $router->get('/', [HomeController::class, 'index']);
  $router->get('/home', [HomeController::class, 'index']);
  $router->get('/usuarios', [UserController::class, 'index']);
  $router->get('/{any}', [ErrorController::class, 'index']);
  $router->post('/logout', [LogoutController::class, 'index']);
});
