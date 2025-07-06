<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
  protected $table = 'products'; // Nombre de la tabla en la base de datos
  protected $primaryKey = 'id'; // Clave primaria de la tabla
  public $timestamps = false;

  protected $fillable = [
    'name',
    'category_id',
    'sub_category_id',
    'brand_id',
    'price_base',
    'price_discount',
    'stock',
    'status'
  ];

  public function category() {
    return $this->belongsTo(CategoryProduct::class, 'category_id', 'id');
  }

  public function subCategory() {
    return $this->belongsTo(CategoryProduct::class, 'sub_category_id', 'id');
  }

  public function brand() {
    return $this->belongsTo(BrandProduct::class, 'brand_id', 'id');
  }
}
