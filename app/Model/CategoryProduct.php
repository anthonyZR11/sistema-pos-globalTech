<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class CategoryProduct extends Model
{
  protected $table = 'categories';
  protected $primaryKey = 'id';
  public $timestamps = false;

  public function product()
  {
    return $this->hasMany(Product::class, 'category_id', 'id');
  }

  // Relación recursiva: Una categoría puede tener muchas subcategorías
  public function subCategories()
  {
    return $this->hasMany(CategoryProduct::class, 'parent_id', 'id');
  }

  // Relación inversa: Una subcategoría pertenece a una categoría (padre)
  public function parentCategory()
  {
    return $this->belongsTo(CategoryProduct::class, 'parent_id', 'id');
  }
}
