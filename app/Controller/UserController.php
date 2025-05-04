<?php

namespace App\Controller;

use Illuminate\Http\Request;

class UserController extends BaseController
{

  public function index(Request $request)
  {
    $this->render("users", []);
  }
}
