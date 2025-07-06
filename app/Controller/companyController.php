<?php

namespace App\Controller;

use Illuminate\Http\Request;

class companyController extends BaseController
{

  public function index(Request $request)
  {
    $this->render("company", []);
  }

  public function show(Request $request)
  {

  }
  public function create(Request $request)
  {
    
  }

  public function update(Request $request)
  {
    header("Content-Type: application/json");

  }

  public function delete($id)
  {
    header("Content-Type: application/json");
  }
    
}
