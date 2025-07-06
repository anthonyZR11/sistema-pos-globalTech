<?php

namespace App\Controller;

use App\Model\CategoryProduct;

class CategoryProductController extends BaseController
{
  public function index()
  {
    $this->render("categoryProduct");
  }
  public function getAllCategoryProducts()
  {
    header("Content-Type: application/json; charset=UTF-8");
    $categoryProduct = CategoryProduct::where("status", 1)
      ->whereNull("parent_id")
      ->orderBy("name", "asc")
      ->get(["id", "name"]);
    echo json_encode($categoryProduct);
  }
  public function getAllSubCategoryProductsByCategory($categoryId) {
    header("Content-Type: application/json; charset=UTF-8");
    $subCategoryProduct = CategoryProduct::where("status", 1)
      ->where("parent_id", $categoryId)
      ->orderBy("name", "asc")
      ->get(["id", "parent_id", "name"]);
    echo json_encode($subCategoryProduct);
  }
}
