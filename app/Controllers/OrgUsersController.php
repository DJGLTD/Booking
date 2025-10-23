<?php
namespace App\Controllers;
use App\Models\Auth;
use App\Services\DB;
use App\Services\Mailer;

class OrgUsersController {
  private function ensureOrgAdmin(){
    if (!Auth::validateSession()){ redirect('/auth/login'); }
    $role = $_SESSION['user']['role'] ?? '';
    if (!in_array($role, ['ORG_ADMIN','INTERNAL_ADMIN'])){ http_response_code(403); exit('Forbidden'); }
  }
  private function orgFlags(){
    $stmt = DB::pdo()->prepare("SELECT block_user_creation, financial_stop, is_disabled FROM organisations WHERE id=?");
    $stmt->execute([ $_SESSION['user']['organisation_id'] ]);
    return $stmt->fetch() ?: ['block_user_creation'=>0,'financial_stop'=>0,'is_disabled'=>0];
  }

  public function list(){
    $this->ensureOrgAdmin();
    $stmt = DB::pdo()->prepare("SELECT * FROM users WHERE organisation_id=? ORDER BY created_at DESC");
    $stmt->execute([ $_SESSION['user']['organisation_id'] ]);
    $users = $stmt->fetchAll();
    view('admin/org_users', ['title'=>'Users','users'=>$users,'flags'=>$this->orgFlags()]);
  }

  public function create(){
    $this->ensureOrgAdmin();
    if (!csrf_validate($_POST['_csrf'] ?? '')){ http_response_code(403); exit('Invalid CSRF'); }
    $flags = $this->orgFlags();
    if ((int)$flags['block_user_creation'] === 1 && $_SESSION['user']['role'] !== 'INTERNAL_ADMIN'){
      return view('admin/org_users', ['error'=>'User creation is blocked for your organisation','users'=>$this->fetchUsers(),'flags'=>$flags]);
    }
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role = $_POST['role'] ?? 'ORG_USER';
    if (!$name || !$email){ return view('admin/org_users', ['error'=>'Name and email required','users'=>$this->fetchUsers(),'flags'=>$flags]); }
    // Default temp password; force reset via emailed code
    $hash = password_hash(bin2hex(random_bytes(8)), PASSWORD_ARGON2ID);
    $stmt = DB::pdo()->prepare("INSERT INTO users (name,work_email,role,password_hash,organisation_id,service_id,is_active) VALUES (?,?,?,?,?,?,1)");
    $stmt->execute([$name,$email,$role,$hash,$_SESSION['user']['organisation_id'], $_SESSION['user']['service_id']]);
    // Send a reset code
    $userId = DB::pdo()->lastInsertId();
    $code = strtoupper(bin2hex(random_bytes(4)));
    $stmt = DB::pdo()->prepare("INSERT INTO otp_codes (user_id, code_hash, expires_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 30 MINUTE))");
    $stmt->execute([$userId, hash('sha256',$code)]);
    Mailer::send($email, 'Set up your account', "<p>Welcome! Use this code to set your password: <strong>{$code}</strong></p>");
    header('Location: /org/users?saved=1'); exit;
  }

  public function reset(){
    $this->ensureOrgAdmin();
    if (!csrf_validate($_POST['_csrf'] ?? '')){ http_response_code(403); exit('Invalid CSRF'); }
    $userId = $_POST['id'] ?? null;
    if (!$userId){ http_response_code(400); exit('Missing id'); }
    // Ensure target is in same org unless Internal Admin
    if ($_SESSION['user']['role'] !== 'INTERNAL_ADMIN'){
      $stmt = DB::pdo()->prepare("SELECT organisation_id, work_email FROM users WHERE id=?");
      $stmt->execute([$userId]); $u = $stmt->fetch();
      if (!$u || $u['organisation_id'] != $_SESSION['user']['organisation_id']){ http_response_code(403); exit('Forbidden'); }
    } else {
      $stmt = DB::pdo()->prepare("SELECT work_email FROM users WHERE id=?"); $stmt->execute([$userId]); $u = $stmt->fetch();
    }
    $code = strtoupper(bin2hex(random_bytes(4)));
    $stmt = DB::pdo()->prepare("INSERT INTO otp_codes (user_id, code_hash, expires_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 30 MINUTE))");
    $stmt->execute([$userId, hash('sha256',$code)]);
    Mailer::send($u['work_email'], 'Password reset code', "<p>Use this code to reset your password: <strong>{$code}</strong></p>");
    header('Location: /org/users?reset=1'); exit;
  }

  public function deactivate(){
    $this->ensureOrgAdmin();
    if (!csrf_validate($_POST['_csrf'] ?? '')){ http_response_code(403); exit('Invalid CSRF'); }
    $userId = $_POST['id'] ?? null;
    if (!$userId){ http_response_code(400); exit('Missing id'); }
    // prevent deactivating yourself
    if ($userId == $_SESSION['user']['id']){ return header('Location: /org/users?error=self'); }
    if ($_SESSION['user']['role'] !== 'INTERNAL_ADMIN'){
      $stmt = DB::pdo()->prepare("UPDATE users SET is_active=0 WHERE id=? AND organisation_id=?");
      $stmt->execute([$userId, $_SESSION['user']['organisation_id']]);
    } else {
      $stmt = DB::pdo()->prepare("UPDATE users SET is_active=0 WHERE id=?");
      $stmt->execute([$userId]);
    }
    header('Location: /org/users?saved=1'); exit;
  }

  private function fetchUsers(){
    $stmt = DB::pdo()->prepare("SELECT * FROM users WHERE organisation_id=? ORDER BY created_at DESC");
    $stmt->execute([ $_SESSION['user']['organisation_id'] ]);
    return $stmt->fetchAll();
  }
}
