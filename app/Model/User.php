<?php

namespace App\Model;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Model
{
  use SoftDeletes;
  
    protected $table = 'users'; // Nombre de la tabla en la base de datos
    protected $primaryKey = 'id'; // Clave primaria de la tabla
    public $timestamps = false; // Desactivar los timestamps automáticos (created_at, updated_at)

    protected $fillable = [
      'firstName',
      'lastName',
      'fullName',
      'email',
      'photo',
      'password'
  ];
  
    protected $hidden = [
      'password',
      'updated_at',
      'deleted_at'
  ];
    // Definir las relaciones con otras tablas si es necesario
    public function roles()
    {
        return $this->belongsTo(Role::class, 'role_id', 'id');
    }

}
// namespace App\Model;

// use PDO;

// class User
// {
//   private $connection;

//     public function __construct(PDO $connection)
//     {
//         $this->connection = $connection;
//     }

//     public function getCurrentUser($userId)
//     {
//         $query = "SELECT v.* FROM users AS u
//           INNER JOIN roles AS r ON u.role_id = r.id
//           INNER JOIN role_view AS rv ON rv.role_id = r.id
//           INNER JOIN views AS v ON rv.view_id = v.id
//           WHERE u.id = :id";
//         $stmt = $this->connection->prepare($query);
//         $stmt->bindParam(':id', $userId, \PDO::PARAM_INT);
//         $stmt->execute();
//         return $stmt->fetchAll(PDO::FETCH_ASSOC);
//     }
// }