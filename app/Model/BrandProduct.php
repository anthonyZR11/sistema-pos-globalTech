<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class BrandProduct extends Model
{
  protected $table = 'brands';
  protected $primaryKey = 'id';
  public $timestamps = false;

  public function categories()
  {
    return $this->belongsToMany(
        CategoryProduct::class,   // Modelo relacionado
        'category_brand',         // Tabla intermedia
        'brand_id',               // FK desde esta tabla (brands) hacia tabla intermedia
        'category_id'             // FK desde tabla intermedia hacia categoría
    );
  }
  
  public function products()
  {
    return $this->hasMany(Product::class, 'brand_id', 'id');
  }
}
