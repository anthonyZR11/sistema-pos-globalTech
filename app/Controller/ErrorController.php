<?php

namespace App\Controller;

use Illuminate\Http\Request;

class ErrorController extends BaseController
{

  public function index(Request $request)
  {
    $this->render("404");
  }
}
