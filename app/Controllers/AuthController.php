<?php
namespace App\Controllers;
use App\Models\Auth;
use App\Services\Mailer;

class AuthController {
  private string $loginAction = '/auth/login';

  public function setLoginAction(string $action): void { $this->loginAction = $action; }

  public function loginForm(){ view('auth/login', ['title'=>'Login', 'action'=>$this->loginAction]); }
  public function login(){
    if (!csrf_validate($_POST['_csrf'] ?? '')) { http_response_code(403); exit('Invalid CSRF'); }
    $email = $_POST['email'] ?? ''; $password = $_POST['password'] ?? '';
    if (!Auth::allowedDomain($email)) return view('auth/login', ['error'=>'Email domain not allowed','action'=>$this->loginAction]);
    $user = Auth::findUserByEmail($email);
    if (!$user || !password_verify($password, $user['password_hash'])) return view('auth/login', ['error'=>'Invalid credentials','action'=>$this->loginAction]);
    // Create OTP
    $code = strval(random_int(100000,999999));
    $codeHash = hash('sha256', $code);
    $expires = date('Y-m-d H:i:s', time() + 600); // 10 min
    Auth::createOtp($user['id'], $codeHash, $expires);
    $_SESSION['_pending_user_id'] = $user['id'];
    Mailer::send($email, 'Your verification code', "<p>Your one-time code is <strong>{$code}</strong>. It expires in 10 minutes.</p>");
    redirect('/auth/verify');
  }
  public function verifyForm(){
    if (!isset($_SESSION['_pending_user_id'])) redirect('/auth/login');
    view('auth/verify', ['title'=>'Verify']);
  }
  public function verify(){
    if (!isset($_SESSION['_pending_user_id'])) redirect('/auth/login');
    if (!csrf_validate($_POST['_csrf'] ?? '')) { http_response_code(403); exit('Invalid CSRF'); }
    $code = $_POST['code'] ?? '';
    $record = Auth::latestOtp($_SESSION['_pending_user_id']);
    if (!$record) return view('auth/verify',['error'=>'No active code']);
    if ($record['code_hash'] !== hash('sha256',$code)) return view('auth/verify',['error'=>'Invalid code']);
    if (strtotime($record['expires_at']) < time()) return view('auth/verify',['error'=>'Code expired']);
    Auth::consumeOtp($record['id']);
    // load user
    $user = $this->findUserById($_SESSION['_pending_user_id']);
    unset($_SESSION['_pending_user_id']);
    Auth::login([ 'id'=>$user['id'], 'name'=>$user['name'], 'email'=>$user['work_email'], 'role'=>$user['role'], 'organisation_id'=>$user['organisation_id'], 'service_id'=>$user['service_id'] ]);
    // Enforce org disabled at login (non-internal)
    if ($user['role'] !== 'INTERNAL_ADMIN' && !empty($user['organisation_id'])){
      $stmt = \App\Services\DB::pdo()->prepare("SELECT is_disabled FROM organisations WHERE id=?");
      $stmt->execute([$user['organisation_id']]);
      $row = $stmt->fetch();
      if ($row && (int)$row['is_disabled']===1){
        \App\Models\Auth::logout();
        return view('auth/login', ['error'=>'Your organisation is disabled. Please contact support.','action'=>$this->loginAction]);
      }
    }
    redirect('/bookings');
  }
  public function logout(){
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Method Not Allowed'); }
    if (!csrf_validate($_POST['_csrf'] ?? '')) { http_response_code(403); exit('Invalid CSRF'); }
    Auth::logout(); redirect('/auth/login');
  }

  public function resetForm(){ view('auth/password_reset', ['title'=>'Password reset']); }
  public function resetRequest(){
    if (!csrf_validate($_POST['_csrf'] ?? '')) { http_response_code(403); exit('Invalid CSRF'); }
    $email = $_POST['email'] ?? '';
    $user = Auth::findUserByEmail($email);
    if ($user){
      $code = strtoupper(bin2hex(random_bytes(4)));
      $codeHash = hash('sha256',$code);
      $expires = date('Y-m-d H:i:s', time() + 1800); // 30 min
      Auth::createOtp($user['id'],$codeHash,$expires);
      Mailer::send($email,'Password reset code',"<p>Use this code to reset your password: <strong>{$code}</strong></p>");
    }
    view('auth/password_reset',['info'=>'If the email exists, a code has been sent.']);
  }
  public function resetVerifyForm(){ view('auth/password_reset_verify', ['title'=>'Verify reset']); }
  public function resetVerify(){
    if (!csrf_validate($_POST['_csrf'] ?? '')) { http_response_code(403); exit('Invalid CSRF'); }
    $email = $_POST['email'] ?? ''; $code = $_POST['code'] ?? ''; $new = $_POST['newPassword'] ?? '';
    $user = Auth::findUserByEmail($email);
    if (!$user) return view('auth/password_reset_verify',['error'=>'Invalid email or code']);
    $record = Auth::latestOtp($user['id']);
    if (!$record || $record['code_hash'] !== hash('sha256',$code)) return view('auth/password_reset_verify',['error'=>'Invalid email or code']);
    if (strtotime($record['expires_at']) < time()) return view('auth/password_reset_verify',['error'=>'Code expired']);
    $hash = password_hash($new, PASSWORD_ARGON2ID);
    $stmt = \App\Services\DB::pdo()->prepare("UPDATE users SET password_hash=? WHERE id=?"); $stmt->execute([$hash,$user['id']]);
    Auth::consumeOtp($record['id']); redirect('/auth/login');
  }

  private function findUserById($id){
    $stmt = \App\Services\DB::pdo()->prepare("SELECT * FROM users WHERE id=? LIMIT 1");
    $stmt->execute([$id]); return $stmt->fetch();
  }
}
