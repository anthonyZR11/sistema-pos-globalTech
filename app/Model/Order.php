<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
  protected $table = 'orders'; // Nombre de la tabla en la base de datos
  protected $primaryKey = 'id'; // Clave primaria de la tabla
  public $timestamps = false;

  protected $fillable = [
    'total',
    'user_id',
    'created_at',
    'updated_at'
  ];
}