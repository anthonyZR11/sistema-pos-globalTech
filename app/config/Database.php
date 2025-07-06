<?php

namespace App\Config;

use App\Bootstrap\App;
use Illuminate\Container\Container;
use Illuminate\Database\Capsule\Manager as Capsule;
use Illuminate\Events\Dispatcher;
use Illuminate\Support\Facades\Facade;

require_once __DIR__ . '/../../vendor/autoload.php';

class Database
{
  public static function setup(): void
  {
    $capsule = new Capsule();

    // Conexión principal
    $capsule->addConnection([
      'driver' => env('DB_CONNECTION', 'mysql'),
      'host' => env('DB_HOST', '127.0.0.1'),
      'port' => env('DB_PORT', '3306'),
      'database' => env('DB_DATABASE', 'database'),
      'username' => env('DB_USERNAME', 'root'),
      'password' => env('DB_PASSWORD', ''),
      'charset' => 'utf8mb4',
      'collation' => 'utf8mb4_unicode_ci',
      'prefix' => '',
    ]);

    // Conexión secundaria (si se necesita otra base de datos)
    $capsule->addConnection([
      'driver' => env('DB_CONNECTION_SECONDARY', 'pgsql'),
      'host' => env('DB_HOST_SECONDARY', '127.0.0.1'),
      'port' => env('DB_PORT_SECONDARY', '5432'),
      'database' => env('DB_DATABASE_SECONDARY', 'second_database'),
      'username' => env('DB_USERNAME_SECONDARY', 'user'),
      'password' => env('DB_PASSWORD_SECONDARY', 'password'),
      'charset' => 'utf8',
      'collation' => 'utf8_unicode_ci',
      'prefix' => '',
    ], 'secondary'); // Se le da un nombre a la conexión secundaria

    // Hacer que Eloquent trabaje con el contenedor de Laravel
    $capsule->setEventDispatcher(new Dispatcher(new Container));
    $capsule->setAsGlobal();
    $capsule->bootEloquent();

    Facade::setFacadeApplication(Container::getInstance());

    // 4. Registrar conexión en el contenedor
    app()->instance('db', $capsule);
    app()->instance('db.connection', $capsule->getConnection());
  }
}
