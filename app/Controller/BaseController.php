<?php

namespace App\Controller;

use App\Model\User;

class BaseController

{
  private static function getDataUserToken() {
    if (!isset($_POST["jwt_user"])) {
      return null;
    }
    $dataToken = json_decode(json_encode($_POST["jwt_user"]), true);
    $userId = $dataToken["sub"] ?? null;

    $user = User::find($userId);
    $roles = $dataToken["roles"];
    $views = $dataToken["views"];

    $data = [
      'user' => $user,
      'roles' => $roles,
      'views' => $views
    ];

    return $data;
  }

  public static function render($view) {
    $viewPath = __DIR__ . "/../View/" . $view . ".php";

    $data = self::getDataUserToken();
    if (file_exists($viewPath)) {
      if($view === "home"){
        include_once __DIR__ . "/../View/home.php";
      } else if($view === "login"){
        include_once $viewPath;
      }else {
        include_once __DIR__ . "/../View/home.php";
        include_once $viewPath;
      }
    } else {
      throw new \Exception("View not found: " . $viewPath);
    }
  }
  
}
