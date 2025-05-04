<?php

namespace App\Controller;

use App\Model\User;
use Illuminate\Http\Request;

class HomeController extends BaseController
{

  public function index(Request $request)
  {


    // var_dump(json_encode($user)); // Para depuración, puedes eliminarlo después
 // Para depuración, puedes eliminarlo después
    // Aquí puedes agregar la lógica para manejar la solicitud de la página de inicio
    // Por ejemplo, puedes obtener datos de la base de datos o realizar otras operaciones necesarias

    // Renderiza la vista de inicio (home) y pasa los datos necesarios
    // self::render("home", ['data' => $data]);
  
    self::render("home");
  }
}
