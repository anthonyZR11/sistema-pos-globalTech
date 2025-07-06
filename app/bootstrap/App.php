<?php

namespace App\Bootstrap;

use App\Config\Database;
use Dotenv\Dotenv;
use Illuminate\Container\Container;
use Illuminate\Events\Dispatcher;
use Illuminate\Routing\Router as BaseRouter;
use Illuminate\Contracts\Events\Dispatcher as DispatcherContract;

require_once __DIR__ . '/../../vendor/autoload.php';

$dotenv = Dotenv::createImmutable(__DIR__ . '/../../');  // Cargar el archivo .env desde la raíz del proyecto
$dotenv->load();

class App
{
    public static function init(): BaseRouter
    {
      require_once __DIR__ . '/helpers.php';
        $container = new Container();

        // Registrar Dispatcher
        $container->bind(DispatcherContract::class, Dispatcher::class);
        $dispatcher = $container->make(DispatcherContract::class);

        Database::setup();
        
        // Crear y retornar el Router
        return new BaseRouter($dispatcher, $container);
    }
}
