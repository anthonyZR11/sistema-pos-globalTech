<?php

namespace App\Controller;

use Illuminate\Http\Request;

class LogoutController extends BaseController
{

  public function index(Request $request)
  {
    if(isset($_COOKIE['jwt'])){
      unset($_COOKIE['jwt']); // Destruir la cookie
      setcookie('jwt', '', time() - 3600, '/'); // Eliminar la cookie del lado del cliente
  }
  return json_encode([
    "status" => "success",
    "message" => "Logout successful"
  ]);
    // Redirigir al usuario a la página de inicio de sesión o a otra página
  }
}
