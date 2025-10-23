<?php
namespace App\Models;
use App\Services\DB;
use PDO;

class Auth {
  public static function user(){ return $_SESSION['user'] ?? null; }
  public static function login($user){ $_SESSION['user'] = $user; }
  public static function logout(){ $_SESSION = []; session_destroy(); }
  public static function allowedDomain($email){
    $parts = explode('@', $email);
    $domain = strtolower($parts[1] ?? '');
    $allowed = array_map('trim', explode(',', getenv('ALLOWED_EMAIL_DOMAINS') ?: ''));
    return in_array($domain, array_map('strtolower',$allowed));
  }
  public static function findUserByEmail($email){
    $stmt = DB::pdo()->prepare("SELECT * FROM users WHERE work_email = ? AND is_active=1 LIMIT 1");
    $stmt->execute([$email]); return $stmt->fetch();
  }
  public static function createOtp($userId, $codeHash, $expiresAt){
    $stmt = DB::pdo()->prepare("INSERT INTO otp_codes (user_id, code_hash, expires_at) VALUES (?, ?, ?)");
    $stmt->execute([$userId, $codeHash, $expiresAt]);
  }
  public static function latestOtp($userId){
    $stmt = DB::pdo()->prepare("SELECT * FROM otp_codes WHERE user_id = ? AND consumed_at IS NULL ORDER BY created_at DESC LIMIT 1");
    $stmt->execute([$userId]); return $stmt->fetch();
  }
  public static function consumeOtp($id){
    $stmt = DB::pdo()->prepare("UPDATE otp_codes SET consumed_at = NOW() WHERE id = ?");
    $stmt->execute([$id]);
  }
}
