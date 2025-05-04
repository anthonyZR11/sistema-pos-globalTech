<?php

namespace App\Model;
use Illuminate\Database\Eloquent\Model;

class RoleView extends Model
{
    protected $table = 'role_view'; // Nombre de la tabla en la base de datos
    protected $primaryKey = 'id'; // Clave primaria de la tabla
    public $timestamps = false; // Desactivar los timestamps automáticos (created_at, updated_at)

    // Definir las relaciones con otras tablas si es necesario
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_view', 'role_id', 'id');
    }

    public function views()
    {
        return $this->hasManyThrough(View::class, RoleView::class, 'role_id', 'id', 'id', 'view_id');
    }

}