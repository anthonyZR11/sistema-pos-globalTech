<?php

namespace App\Controller;

use App\Model\Role;

class RoleController extends BaseController
{

  public function index()
  {
    $this->render("roles", []);
  }
  public function show()
  {
    $roles = Role::select('id', 'name')
      ->where("status", "=", 1)
      ->get();
    
      echo json_encode([
        'status' => "success",
        'message' => 'Roles retrieved successfully',
        'data' => $roles
      ]);
      exit();
  }

  public function getViewToRoles()
  {
    $role = Role::with([
      'views:id,name,file,icon,class,parent_id'
    ])
      ->select('id', 'name')
      ->where("status", "=", 1)
      ->get();

    if (!$role) {
      http_response_code(400);  // Esto es equivalente a header("HTTP/1.1 401 Unauthorized")
      echo json_encode(['error' => 'Role not exists in the system']);
      exit();
    }

    echo json_encode([
      'status' => "success",
      'message' => 'Role retrieved successfully',
      'data' => $role
    ]);
    exit();
  }

  public function createViewToRole()
  {
    $data = json_decode(file_get_contents('php://input'), true);
    $roleId = $data['role_id'] ?? null;
    $views = $data['views'] ?? null;

    if (empty($roleId) || empty($views)) {
      http_response_code(400);  // Esto es equivalente a header("HTTP/1.1 400 Bad Request")
      echo json_encode(['error' => 'Role ID and View ID are required']);
      exit();
    }

    $role = Role::find($roleId);
    if (!$role) {
      http_response_code(404);
      echo json_encode(['error' => 'Role not found']);
      exit();
    }

    $role->views()->sync($views);

    echo json_encode([
      'status' => "success",
      'message' => 'View assigned to role successfully',
      'data' => $role
    ]);
    exit();
  }
}