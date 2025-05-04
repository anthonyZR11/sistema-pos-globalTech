<?php

namespace App\Config;

require_once __DIR__ . '/../../vendor/autoload.php';

use App\Helper\LoggerHelper;
use Dotenv\Dotenv;
use PDO;
use PDOException;

class Connection
{
    private static $instance = null;
    private static $isConnected = false;  // Esto asegurará que solo se registre el log una vez
    private $pdo;

    // Constructor privado para asegurarnos de que solo haya una instancia
    private function __construct()
    {
        $dotenv = Dotenv::createImmutable(__DIR__ . "/../../");
        $dotenv->load();

        $host = $_ENV['DB_HOST'];
        $database = $_ENV['DB_DATABASE'];
        $username = $_ENV['DB_USERNAME'];
        $password = $_ENV['DB_PASSWORD'];

        $this->connect($host, $database, $username, $password);
    }

    // Método estático para obtener la instancia única (Singleton)
    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new Connection();
        }
        return self::$instance;
    }

    // Método de conexión a la base de datos
    private function connect($host, $database, $username, $password)
    {
        try {
            if ($this->pdo !== null) {
                return;  // La conexión ya existe, no es necesario reconectar
            }

            // Crear una nueva conexión si no existe
            $this->pdo = new PDO("mysql:host=$host;dbname=$database;", $username, $password);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Loguear la conexión solo una vez
            if (!self::$isConnected) {
                $testConnection = $this->pdo->prepare("SELECT 1 + 1 AS result");
                $testConnection->execute();
                $result = $testConnection->fetch(PDO::FETCH_ASSOC);

                // Registrar el log solo la primera vez que la conexión se realiza
                LoggerHelper::getInstance()->log("Connection", "connection successfully: 1+1={$result['result']}");
                self::$isConnected = true;  // Marcar como logueado
            }

        } catch (PDOException $e) {
            // Si hay un error, lo registramos
            LoggerHelper::getInstance()->log("Connection", "Connection failed: {$e->getMessage()}", "ERROR");
        }
    }

    // Obtener la instancia de la conexión PDO
    public function getConnection(): PDO
    {
        return $this->pdo;
    }

    // Cerrar la conexión (si es necesario)
    public function closeConnection(): void
    {
        $this->pdo = null;  // Cerrar la conexión cuando ya no se necesite
    }
}
