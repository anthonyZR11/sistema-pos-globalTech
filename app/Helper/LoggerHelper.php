<?php

namespace App\Helper;

date_default_timezone_set('America/Lima');
class LoggerHelper
{
  private static $instance = null;
  private function existDirectory($fileName, $directory = "logs"): string
  {
    $directory = __DIR__ . "/../{$directory}";
    $routeFile = "{$directory}/{$fileName}.log";

    if (!is_dir($directory)) {
      mkdir($directory, 0777, true);
    }

    if (!file_exists($routeFile)) {
      file_put_contents($routeFile,  "", FILE_APPEND);
    }

    return $routeFile;
  }

  private function processMessage($message, $levelInfo): mixed
  {
    $timestamp = date('Y-m-d h:m:s A');

    if (is_array($message)) {
      $message = json_encode($message);
    }
    $message = "[{$timestamp}] {$levelInfo}: {$message} \n";

    return $message;
  }

  public function log($fileName, $message, $levelInfo = "INFO"): void
  {
    $routeFile = $this->existDirectory($fileName);
    $message = $this->processMessage($message, $levelInfo);

    file_put_contents($routeFile,  $message, FILE_APPEND);
  }

  public static function getInstance(): LoggerHelper
  {
    if (self::$instance === null) {
      self::$instance = new LoggerHelper();
    }
    return self::$instance;
  }
}
