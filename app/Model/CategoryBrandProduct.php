<?php
namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class CategoryBrandProduct extends Model
{
  protected $table = 'category_brand';
  protected $primaryKey = 'id';
  public $timestamps = false;
}