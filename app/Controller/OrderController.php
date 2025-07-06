<?php

namespace App\Controller;

use App\Model\Order;
use App\Model\OrderDetail;
use Illuminate\Support\Facades\DB;

class OrderController extends BaseController
{
  public function store()
  {
    header("Content-Type: application/json");

    $input = json_decode(file_get_contents('php://input'), true);
    $products = $input["products"] ?? null;
    $user = self::getDataUserToken();
    $userId = $user['user']['id'] ?? null;
    $totalAmount = 0;

    DB::connection()->beginTransaction();
    try {
      foreach ($products as $product) {
        $totalAmount += floatval($product["subtotal"]);
      };

      $order = Order::create(["total" => $totalAmount, "user_id" => $userId]);


      foreach ($products as $product) {
        OrderDetail::create([
          "order_id" => $order->id,
          "product_id" => $product["id"],
          "price" => $product["price"],
          "quantity" => $product["quantity"],
          "sub_total" => $product["subtotal"]
        ]);
      };

      DB::connection()->commit();

      http_response_code(201); // Creado exitosamente
      echo json_encode([
        'status' => 'success',
        'message' => 'Pedido creado exitosamente.',
        'order_id' => $order->id,
        'data' => []
      ]);
    } catch (\PDOException $e) {
      header("Content-Type: application/json");
      $msg = $e->getMessage();

      DB::connection()->rollBack();

      if (str_contains($msg, 'ERR_STOCK_INSUFICIENTE')) {
        http_response_code(400);
        echo json_encode(['error' => 'No hay suficiente stock.']);
        exit();
      } else {
        http_response_code(500); // Error inesperado o del servidor
        echo json_encode(['error' => 'Error interno.', 'detalle' => $msg]);
        exit();
      }
    }
  }
}
