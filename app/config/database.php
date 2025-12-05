<?php
class Database {
  private static $conn = null;

  public static function get() {
    if (!self::$conn) {

      $host = 'tarea4-db';
      $db   = 'tarea4_db';

      $user = 'tarea4_user';
      $pass = 'tarea4_pass';

      $dsn = "mysql:host=$host;dbname=$db";

      try {
        $pdo = new PDO($dsn, $user, $pass);
      } catch (PDOException $e) {
        throw new Exception('Error de conexión: ' . $e->getMessage());
      }

      self::$conn = $pdo;
      register_shutdown_function(fn() => self::$conn = null);
    }

    return self::$conn;
  }
}