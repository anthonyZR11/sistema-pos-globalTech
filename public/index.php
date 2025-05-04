<?php

use App\Bootstrap\App;
use App\Bootstrap\Kernel;

require_once __DIR__ . '/../vendor/autoload.php';

$router = App::init();

require __DIR__ . '/../app/routes/web.php';
$router->group(['prefix' => 'api'], fn($router) => require __DIR__ . '/../app/routes/api.php');

Kernel::handle($router);
