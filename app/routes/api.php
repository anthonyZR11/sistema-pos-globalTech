<?php

use App\Controller\BrandProductController;
use App\Controller\HomeController;
use App\Middleware\AuthMiddleware;

use App\Controller\CategoryProductController;
use App\Controller\LoginController;
use App\Controller\OrderController;
use App\Controller\ProductController;
use App\Controller\RoleController;
use App\Controller\UserController;

$router->post('/login', [LoginController::class, 'loginUser']);


$router->group(['middleware' => [AuthMiddleware::class]], function ($router) {
  // Rutas de la API que requieren autenticación
  $router->get('/summary', [HomeController::class, 'getSummaryData']);
  $router->get('/summary-products', [HomeController::class, 'getSummaryProducts']);
  $router->get('/summary-users', [HomeController::class, 'getSummaryUsers']);

  $router->get('/users', [UserController::class, 'show']);
  $router->post('/users', [UserController::class, 'create']);
  $router->post('/users/{id}', [UserController::class, 'update']);
  $router->put('/users/{id}/change-password', [UserController::class, 'changePassword']);
  $router->patch('/users/{id}/change-status', [UserController::class, 'changeStatus']);
  $router->delete('/users/{id}', [UserController::class, 'delete']);

  $router->get('/roles', [RoleController::class, 'show']);
  $router->get('/roles/views', [RoleController::class, 'getViewToRoles']);
  $router->post('/roles/views', [RoleController::class, 'createViewToRole']);

  $router->get('/products', [ProductController::class, 'show']);
  $router->get('/get-all-products', [ProductController::class, 'getAllProducts']);
  $router->post('/products', [ProductController::class, 'create']);
  $router->post('/products/{id}', [ProductController::class, 'update']);

  $router->get('/categories', [CategoryProductController::class, 'getAllCategoryProducts']);
  $router->get('/categories/{id}/subcategories', [CategoryProductController::class, 'getAllSubCategoryProductsByCategory']);
  
  
  $router->get('/brands/categories/{id}', [BrandProductController::class, 'getAllBrandProducts']);

  $router->post('/orders', [OrderController::class, 'store']);
});