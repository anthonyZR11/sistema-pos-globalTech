<?php

namespace App\Controller;

use App\Model\User;

class BaseController

{
  protected static function getDataUserToken()
  {
    if (!isset($_POST["jwt_user"])) {
      return null;
    }
    $dataToken = json_decode(json_encode($_POST["jwt_user"]), true);
    $userId = $dataToken["user_id"] ?? null;

    $user = User::find($userId);
    $user = $user->toArray();

    $rolViews = User::with([
      'roles:id,name', // Solo traer 'id' y 'name' de los roles
      'roles.views:id,name,file,icon,class,parent_id' // Solo traer 'id' y 'name' de los views relacionados con el role
    ])
      ->select('id', 'firstName', 'status', 'lastName', 'fullName', 'email', 'password', 'role_id')
      ->where("deleted_at", "=", null) // Cambia '1' por el ID del usuario que deseas obtener
      ->where("id", "=", $user["id"])->first();

    $roles = [
      "id" => $rolViews["roles"]["id"],
      "name" => $rolViews["roles"]["name"]
    ];
    $views = $rolViews["roles"]["views"];

    $data = [
      'user' => $user,
      'roles' => $roles,
      'views' => $views
    ];

    return $data;
  }

  public static function render($view)
  {
    $viewPath = __DIR__ . "/../View/" . $view . ".php";
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $uri = urldecode(str_replace("/", "", $uri));
    
    $data = self::getDataUserToken();


    
    if (file_exists($viewPath)) {
      if (isset($data) && $data !== null) {
        $viewFiles = array_column($data['views']->toArray(), 'file');

        if (!in_array($uri, $viewFiles)) {
          $view = 404;
          include_once __DIR__ . "/../View/home.php";
          include_once __DIR__ . "/../View/404.php";
          // return;
          exit();
        }
      }


      if ($view === "home") {
        include_once __DIR__ . "/../View/home.php";
      } else if ($view === "login") {
        include_once $viewPath;
      } else {
        include_once __DIR__ . "/../View/home.php";
        include_once $viewPath;
      }
    } else {
      throw new \Exception("View not found: " . $viewPath);
    }
  }
}
