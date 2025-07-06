<?php

namespace App\Controller;

use App\Model\User;
use Illuminate\Http\Request;
use App\Helper\CloudinaryHelper;
use Exception;

class UserController extends BaseController
{

  public function index(Request $request)
  {
    $this->render("users", []);
  }

  public function show(Request $request)
  {
    $users = User::with('roles')
      ->where("deleted_at", "=", null)
      ->get();
    return json_encode($users, JSON_PRETTY_PRINT);
  }
  public function create(Request $request)
  {
    $firstName = $_POST["firstName"] ?? null;
    $lastName = $_POST["lastName"] ?? null;
    $email = $_POST["email"] ?? null;
    $fileTmpName = $_FILES["filePhoto"]["tmp_name"] ?? null;

    CloudinaryHelper::init();
    $cloudinary = new CloudinaryHelper();

    try {

      if (!empty($fileTmpName)) {
        $cloudImage = $cloudinary->uploadFile($fileTmpName, [
          'folder' => 'users',
          'public_id' => uniqid(),
          'resource_type' => 'image', // o 'auto'
          'unique_filename' => false
        ]);
      }

      $filePhoto = $cloudImage['secure_url'] ?? null;

      try {
        User::create([
          'firstName' => $firstName,
          'lastName' => $lastName,
          'fullName' => $firstName . " " . $lastName,
          'email' => $email,
          'photo' => $filePhoto
        ]);

        echo json_encode([
          'status' => 'success',
          'message' => 'User created successfully',
          'data' => []
        ], JSON_PRETTY_PRINT);
      } catch (Exception $e) {
        echo "Error create user: " . $e->getMessage();
      }
    } catch (Exception $e) {
      echo "Error uploading file: " . $e->getMessage();
    }
  }

  public function update(Request $request)
  {
    header("Content-Type: application/json");

    $userId = $_POST["userId"] ?? null;
    $firstName = $_POST["firstName"] ?? null;
    $lastName = $_POST["lastName"] ?? null;
    $email = $_POST["email"] ?? null;
    $fileTmpName = $_FILES["filePhoto"]["tmp_name"] ?? null;

    CloudinaryHelper::init();
    $cloudinary = new CloudinaryHelper();

    $userPhoto = User::where('id', $userId)->select('photo')->first();

    try {
      if (!empty($fileTmpName) && empty($userPhoto["photo"])) {
        $cloudImage = $cloudinary->uploadFile($fileTmpName, [
          'folder' => 'users',
          'public_id' => uniqid(),
          'resource_type' => 'image', // o 'auto'
          'unique_filename' => false
        ]);
      }

      $filePhoto = $cloudImage['secure_url'] ?? $userPhoto["photo"];

      try {
        $user = User::where('id', $userId)->update([
          'firstName' => $firstName,
          'lastName' => $lastName,
          'fullName' => $firstName . " " . $lastName,
          'email' => $email,
          'photo' => $filePhoto
        ]);

        if ($user === 0) {
          echo json_encode([
            'status' => 'success',
            'message' => 'No changes made, data is identical',
            'data' => []
          ], JSON_PRETTY_PRINT);
          exit();
        }

        echo json_encode([
          'status' => 'success',
          'message' => 'User updated successfully',
          'data' => []
        ], JSON_PRETTY_PRINT);
      } catch (Exception $e) {
        echo "Error update user: " . $e->getMessage();
      }
    } catch (Exception $e) {
      echo "Error uploading file: " . $e->getMessage();
    }
  }

  public function changeStatus($id) 
  {
    header("Content-Type: application/json");

    $input = json_decode(file_get_contents('php://input'), true);
    $status = $input["status"] ?? null;

    $user = User::find($id);
    
  if ($status === null || ($status !== 0 && $status != 1)) {
      echo json_encode([
        'status' => 'error',
        'message' => 'Status is required'
      ]);
      exit();
    }

    if ($user->role_id === 1) {
      echo json_encode([
        'status' => 'error',
        'message' => 'User super admin cannot be updated'
      ]);
      exit();
    }

    $user->status = $status;
    $user->update();

    echo json_encode([
      'status' => 'success',
      'message' => 'user status updated successfully',
    ]);
  }

  public function changePassword($id)
  {
    header("Content-Type: application/json");

    $input = json_decode(file_get_contents('php://input'), true);

    $password = $input["password"] ?? null;
    $confirmPassword = $input["confirmPassword"] ?? null;

    if (empty($password) || empty($confirmPassword)) {
      echo json_encode([
        'status' => 'error',
        'message' => 'Password and new password are required'
      ]);
      exit();
    }

    if ($password !== $confirmPassword) {
      echo json_encode([
        'status' => 'error',
        'message' => 'Passwords do not match'
      ]);
      exit();
    }

    try {
      User::where('id', $id)->update([
        'password' => password_hash($password, PASSWORD_ARGON2I)
      ]);

      echo json_encode([
        'status' => 'success',
        'message' => 'Password updated successfully',
        'data' => []
      ], JSON_PRETTY_PRINT);
    } catch (Exception $e) {
      echo "Error update password: " . $e->getMessage();
    }
  }

  public function delete($id)
  {
    header("Content-Type: application/json");

    $user = User::find($id);

    if (!$user) {
      echo json_encode([
        'status' => 'error',
        'message' => 'User not found'
      ]);
      exit();
    }

    // Verificar si el usuario es super admin
    if ($user->role_id === 1) {
      echo json_encode([
        'status' => 'error',
        'message' => 'User super admin cannot be deleted'
      ]);
      exit();
    }

    $user->delete();
    echo json_encode([
      'status' => 'success',
      'message' => 'User deleted successfully'
    ]);
  }
}
