<?php

use App\Controller\BrandProductController;
use App\Controller\CartSaleController;
use App\Controller\CategoryProductController;
use App\Controller\companyController;
use App\Controller\ErrorController;
use App\Controller\HomeController;
use App\Controller\LoginController;
use App\Controller\LogoutController;
use App\Controller\ProductController;
use App\Controller\RoleController;
use App\Controller\SubCategoryProductController;
use App\Controller\UserController;
use App\Middleware\AuthMiddleware;
use App\Middleware\GuestMiddleware;
use App\Model\BrandProduct;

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
  $router->get('/roles', [RoleController::class, 'index']);
  $router->get('/compañia', [companyController::class, 'index']);
  $router->get('/punto-de-venta', [CartSaleController::class, 'index']);
  $router->get('/productos', [ProductController::class, 'index']);
  $router->get('/categorias', [CategoryProductController::class, 'index']);
  $router->get('/sub-categorias', [CategoryProductController::class, 'index']);
  $router->get('/sub-categorias', [SubCategoryProductController::class, 'index']);
  $router->get('/marcas', [BrandProductController::class, 'index']);
  $router->get('/{any}', [ErrorController::class, 'index']);
  $router->post('/logout', [LogoutController::class, 'index']);
});
