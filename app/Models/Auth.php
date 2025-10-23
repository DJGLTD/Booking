<?php
namespace App\Models;
use App\Services\DB;
use PDO;

class Auth {
  public static function user(){
    if (!self::validateSession()) {
      return null;
    }
    return $_SESSION['user'] ?? null;
  }

  public static function login($user){
    if (session_status() !== PHP_SESSION_ACTIVE) {
      session_start();
    }
    session_regenerate_id(true);

    $_SESSION['user'] = $user;

    $pdo = DB::pdo();
    $pdo->prepare("UPDATE users SET last_login_at = NOW(), last_login_ip = ? WHERE id = ?")
        ->execute([ self::clientIp(), $user['id'] ]);

    $stmt = $pdo->prepare("INSERT INTO login_sessions (user_id, session_identifier, ip_address, user_agent, logged_in_at, last_seen_at, last_ip_address) VALUES (?, ?, ?, ?, NOW(), NOW(), ?)");
    $sessionId = session_id();
    $ip = self::clientIp();
    $agent = substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255);
    $stmt->execute([$user['id'], $sessionId, $ip, $agent, $ip]);
    $_SESSION['_login_session_id'] = $pdo->lastInsertId();
  }

  public static function logout(){
    if (!empty($_SESSION['_login_session_id'])) {
      DB::pdo()->prepare("UPDATE login_sessions SET logged_out_at = NOW() WHERE id = ? AND logged_out_at IS NULL")
        ->execute([ $_SESSION['_login_session_id'] ]);
    }
    $_SESSION = [];
    if (session_status() === PHP_SESSION_ACTIVE) {
      $params = session_get_cookie_params();
      if (!headers_sent()) {
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
      }
      session_destroy();
    }
    if (session_status() === PHP_SESSION_NONE) {
      session_start();
      session_regenerate_id(true);
      $_SESSION = [];
    }
  }

  public static function validateSession(bool $updateLastSeen = true): bool {
    if (empty($_SESSION['user']) || empty($_SESSION['_login_session_id'])) {
      return false;
    }

    $stmt = DB::pdo()->prepare("SELECT * FROM login_sessions WHERE id = ? LIMIT 1");
    $stmt->execute([ $_SESSION['_login_session_id'] ]);
    $record = $stmt->fetch();

    if (!$record || $record['logged_out_at'] !== null || $record['session_identifier'] !== session_id()) {
      self::logout();
      return false;
    }

    if ($updateLastSeen) {
      DB::pdo()->prepare("UPDATE login_sessions SET last_seen_at = NOW(), last_ip_address = ? WHERE id = ?")
        ->execute([ self::clientIp(), $_SESSION['_login_session_id'] ]);
    }

    return true;
  }

  private static function clientIp(): ?string {
    $ip = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? null;
    if ($ip === null) {
      return null;
    }
    $ipParts = explode(',', $ip);
    return trim($ipParts[0]);
  }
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
