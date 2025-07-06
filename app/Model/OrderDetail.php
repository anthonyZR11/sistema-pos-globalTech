<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class OrderDetail extends Model
{
  protected $table = 'order_detail'; // Nombre de la tabla en la base de datos
  protected $primaryKey = 'id'; // Clave primaria de la tabla
  public $timestamps = false;

  protected $fillable = [
    'order_id',
    'product_id',
    'price',
    'quantity',
    'sub_total'
  ];
}
