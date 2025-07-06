<?php

namespace App\Controller;

use App\Model\BrandProduct;

class BrandProductController extends BaseController
{
  public function index() 
  {
    $this->render("brandProduct");
  }

  public function getAllBrandProducts($categoryId = null)
  {
    $brandProducts = BrandProduct::select('id', 'name')->with('categories')
      ->whereHas('categories', function ($query) use ($categoryId) {
        $query->where('categories.id', $categoryId);
      })
      ->get();



    echo json_encode($brandProducts);
  }
}
