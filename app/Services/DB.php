<?php
namespace App\Services;
use PDO; use PDOException;

class DB {
  private static ?PDO $pdo = null;
  public static function pdo(): PDO {
    if (self::$pdo) return self::$pdo;
    $dsn = sprintf('%s:host=%s;port=%s;dbname=%s;charset=%s',
      getenv('DB_DRIVER') ?: 'mysql',
      getenv('DB_HOST') ?: 'localhost',
      getenv('DB_PORT') ?: '3306',
      getenv('DB_DATABASE') ?: 'bnb_portal',
      getenv('DB_CHARSET') ?: 'utf8mb4'
    );
    self::$pdo = new PDO($dsn, getenv('DB_USERNAME'), getenv('DB_PASSWORD'), [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    return self::$pdo;
  }
}
