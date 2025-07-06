<?php

namespace App\Controller;

use App\Model\User;
use Firebase\JWT\JWT;
use Dotenv\Dotenv;

require_once __DIR__ . '/../../vendor/autoload.php';

header("Content-Type: application/json");

class LoginController extends BaseController
{
  public function index()
  {
    self::render("login");
  }

  public function loginUser()
  {
    $email = $_POST['email'] ?? null;
    $password = $_POST['password'] ?? null;

    if (empty($email) || empty($password)) {
      http_response_code(400);  // Esto es equivalente a header("HTTP/1.1 400 Bad Request")

      echo json_encode(['error' => 'Email and password are required']);
      exit();
    }

    $user = User::where("email", "=", $email)->first(); // Cambia '1' por el ID del usuario que deseas obtener

    if (!$user) {
      http_response_code(400);  // Esto es equivalente a header("HTTP/1.1 401 Unauthorized")
      echo json_encode(['error' => 'User not exists in the system']);
      exit();
    }

    if ($user["status"] === 0) {
      http_response_code(401);  // Esto es equivalente a header("HTTP/1.1 401 Unauthorized")
      echo json_encode(['error' => 'User is inactive']);
      exit();
    }

    if ($user && password_verify($password, $user["password"])) {

      // Obtener fecha de emisión y expiración del token
      $issuedAt = time();
      $expirationTime = $issuedAt + 3600;  // El token será válido por 1 hora
      $payload = [
        "user_id" => $user["id"],
        "role_id" => $user["role_id"],
        "iat" => $issuedAt, // Fecha de emisión
        "exp" => $expirationTime
      ];

      $jwt = JWT::encode($payload, env("JWT_SECRET"), "HS256");

      setcookie('jwt', $jwt, [
        'expires' => $expirationTime,
        'path' => '/', // La cookie estará disponible en todo el dominio
        'domain' => '', // Asegúrate de usar tu dominio
        'secure' => false, // La cookie solo se enviará a través de HTTPS
        'httponly' => false, // La cookie no será accesible via JavaScript (previene ataques XSS)
        'samesite' => 'Strict' // Mejora la seguridad al evitar que la cookie sea enviada en solicitudes de sitios cruzados
      ]);


      return json_encode([
        "status" => "success",
        "message" => "Login successful"
      ]);

      exit();
    } else {
      http_response_code(401);  // Esto es equivalente a header("HTTP/1.1 401 Unauthorized")
      echo json_encode(['error' => 'Invalid email or password']);
      exit();
    }
  }
}
