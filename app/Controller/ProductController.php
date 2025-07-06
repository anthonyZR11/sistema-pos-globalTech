<?php

namespace App\Controller;

use App\Model\Product;

class ProductController extends BaseController
{
  public function index()
  {
    $this->render("products");
  }

  public function show()
  {
    try {
      $products = Product::where([
        ['status', '=', 1],
        ['stock', '>', 0]
      ])
        ->get();
      echo json_encode($products);
    } catch (\Exception $e) {
      http_response_code(500);
      echo json_encode(['error' => 'Internal Server Error']);
    }
  }
  public function getAllProducts()
  {
    try {
      $products = Product::with('category', 'subCategory', 'brand')->where([
        ['status', '=', 1]
      ])
        ->get()
        ->map(function ($product) {
          return [
            'id' => $product->id,
            'name' => $product->name,
            'price_base' => $product->price_base,
            'category_id' => $product->category_id,
            'sub_category_id' => $product->sub_category_id,
            'stock' => $product->stock,
            'category' => [
              'id' => $product->category->id ?? null,
              'name' => $product->category->name ?? null,
            ],
            'sub_category' => [
              'id' => $product->subCategory->id ?? null,
              'name' => $product->subCategory->name ?? null,
            ],
            'brand' => [
              'id' => $product->brand->id ?? null,
              'name' => $product->brand->name ?? null,
            ]
          ];
        });
      echo json_encode($products);
    } catch (\Exception $e) {
      http_response_code(500);
      var_dump($e->getMessage());
      echo json_encode(['error' => 'Internal Server Error']);
    }
  }

  public function create()
  {
    header("Content-Type: application/json");

    $input = $_POST ?? null;
    $name = $input["name"] ?? null;
    $brand_id = $input["brand_id"] ?? null;
    $category_id = $input["category_id"] ?? null;
    $sub_category_id = $input["sub_category_id"] ?? null;
    $price = $input["price"] ?? null;
    $priceDiscount = $input["price"] ?? null;
    $stock = $input["stock"] ?? null;

    try {
      $product = Product::create([
        "name" => $name,
        "category_id" => $category_id,
        "brand_id" => $brand_id,
        "sub_category_id" => $sub_category_id,
        "price_base" => $price,
        "price_discount" => $priceDiscount,
        "stock" => $stock
      ]);

      http_response_code(201); // Creado exitosamente
      echo json_encode([
        'status' => 'success',
        'message' => 'Producto creado exitosamente.',
        'data' => $product
      ]);
      exit();
    } catch (\PDOException $e) {
      if ($e->errorInfo[1] == 1062) {
        // Error de duplicado
        http_response_code(201); // Conflicto
        echo json_encode([
          "status" => "warning",
          'message' => 'El producto ya existe.',
          'detalle' => $e->getMessage()
        ]);
      } else {
        // Otro error de base de datos
        http_response_code(500); // Error del servidor
        echo json_encode([
          "status" => "error",
          'message' => 'Error al crear el producto.',
          'detalle' => $e->getMessage()
        ]);
      }
      exit();
    }
  }

  public function update($id)
  {
    header("Content-Type: application/json");
    
    $input = $_POST ?? null;
    $name = $input["name"] ?? null;
    $category_id = $input["category_id"] ?? null;
    $sub_category_id = $input["sub_category_id"] ?? null;
    $brand_id = $input["brand_id"] ?? null;
    $price = $input["price_base"] ?? null;
    $priceDiscount = $input["price_base"] ?? null;
    $stock = $input["stock"] ?? null;


    $product = Product::find($id);

    $product->name = $name;
    $product->category_id = $category_id;
    $product->sub_category_id = $sub_category_id;
    $product->brand_id = $brand_id;
    $product->price_base = $price;
    $product->price_discount = $priceDiscount;
    $product->stock = $stock;
    $product->save();

    echo json_encode([
        'status' => 'success',
        'message' => 'Producto Actualizado exitosamente.'
      ]);
  }
}
