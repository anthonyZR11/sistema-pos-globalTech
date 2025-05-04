<?php

namespace App\Model;
use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    protected $table = 'permissions'; // Nombre de la tabla en la base de datos
    protected $primaryKey = 'id'; // Clave primaria de la tabla
    public $timestamps = false; // Desactivar los timestamps automáticos (created_at, updated_at)

    // Definir las relaciones con otras tablas si es necesario
    public function role()
    {
        return $this->belongsTo('Role', 'role_id');
    }

}