<?php

namespace App\Helper;
// Use Composer to manage your PHP library dependency
require __DIR__ . '/../../vendor/autoload.php';

use Cloudinary\Configuration\Configuration;
// Use the SearchApi class for searching assets
use Cloudinary\Api\Search\SearchApi;
// Use the AdminApi class for managing assets
use Cloudinary\Api\Admin\AdminApi;
// Use the UploadApi class for uploading assets
use Cloudinary\Api\Upload\UploadApi;
use Cloudinary\Cloudinary;
use Exception;

class CloudinaryHelper
{

  public static function init()
  {
    $cloudinary_url = env('CLOUDINARY_URL');

    try {
      if (empty($cloudinary_url)) {
        throw new \Exception("CLOUDINARY_URL is not set in the environment variables.");
      }
      Configuration::instance($cloudinary_url);
    } catch (Exception $e) {
      echo "Error initializing Cloudinary: " . $e->getMessage();
      exit;
    }
  }

  public function uploadFile($filePath, $options = [])
  {
    $uploadApi = new UploadApi();
    return $uploadApi->upload($filePath, $options);
  }
}
