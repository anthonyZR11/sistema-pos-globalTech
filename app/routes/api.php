<?php

use App\Controller\LoginController;

$router->post('/login', [LoginController::class, 'loginUser']);


// $router->group(['middleware' => [AuthMiddleware::class]], function ($router) {
//   // Rutas de la API que requieren autenticación
//   $router->get('/user-data', [UserDataController::class, 'index']);
//   $router->post('/update-profile', [UserProfileController::class, 'update']);
// });