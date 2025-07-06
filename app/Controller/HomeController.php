<?php

namespace App\Controller;

use App\Model\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends BaseController
{

  public function index(Request $request)
  {
    self::render("home");
  }

  public function getSummaryData(Request $request)
  {
    // Aquí puedes agregar la lógica para obtener los datos resumidos
    $summary = DB::table('v_summary_data')->first();

    if ($summary) {
      $data = [
        "status" => "success",
        "message" => "Summary data retrieved successfully",
        "data" => $summary
      ];
      echo json_encode($data, JSON_PRETTY_PRINT);
    } else {
      http_response_code(404);
      echo json_encode(['message' => 'No data found'], JSON_PRETTY_PRINT);
    }
  }
}
