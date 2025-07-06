<?php

namespace App\Model;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $table = 'roles'; // Nombre de la tabla en la base de datos
    protected $primaryKey = 'id'; // Clave primaria de la tabla
    public $timestamps = false; // Desactivar los timestamps automáticos (created_at, updated_at)

    protected $fillable = [
        'id',
        'name',
        'description',
        'status',
        'created_at',
        'updated_at'
    ];
    // Definir las relaciones con otras tablas si es necesario
    public function users()
    {
      return $this->belongsTo(User::class, 'role_id', 'id');
    }

    public function views()
    {
        return $this->belongsToMany(View::class, 'role_view', 'role_id', 'view_id');
    }

    public function roleView()
    {
      return $this->hasMany(RoleView::class, 'role_id', 'id');
    }

}