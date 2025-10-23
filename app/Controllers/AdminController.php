<?php
namespace App\Controllers;
use App\Models\Auth;
use App\Services\DB;

class AdminController {
  public function orgs(){
    $this->ensureInternal();
    $stmt = \App\Services\DB::pdo()->query("SELECT * FROM organisations ORDER BY created_at DESC");
    $orgs = $stmt->fetchAll();
    view('admin/orgs',['title'=>'Organisations','orgs'=>$orgs]);
  }
  public function dashboard(){
    $this->ensureInternal();
    $pdo = DB::pdo();
    $active = $pdo->query("SELECT ls.*, u.name, u.work_email FROM login_sessions ls JOIN users u ON u.id = ls.user_id WHERE ls.logged_out_at IS NULL ORDER BY ls.last_seen_at DESC")
      ->fetchAll();
    $recent = $pdo->query("SELECT id, name, work_email, last_login_at, last_login_ip FROM users ORDER BY last_login_at DESC LIMIT 20")
      ->fetchAll();
    view('admin/dashboard', [
      'title' => 'Admin Dashboard',
      'activeSessions' => $active,
      'recentLogins' => $recent,
    ]);
  }
  public function orgEdit(){
    $this->ensureInternal();
    $id = $_GET['id'] ?? null; if(!$id){ http_response_code(400); exit('Missing id'); }
    $stmt = \App\Services\DB::pdo()->prepare("SELECT * FROM organisations WHERE id=?");
    $stmt->execute([$id]); $org = $stmt->fetch(); if(!$org){ http_response_code(404); exit('Not found'); }
    view('admin/org_edit',['title'=>'Edit Organisation','org'=>$org]);
  }
  public function orgSave(){
    $this->ensureInternal();
    if (!csrf_validate($_POST['_csrf'] ?? '')){ http_response_code(403); exit('Invalid CSRF'); }
    $id = $_POST['id'];
    $block = isset($_POST['block_user_creation']) ? 1 : 0;
    $fin = isset($_POST['financial_stop']) ? 1 : 0;
    $dis = isset($_POST['is_disabled']) ? 1 : 0;
    $stmt = \App\Services\DB::pdo()->prepare("UPDATE organisations SET block_user_creation=?, financial_stop=?, is_disabled=? WHERE id=?");
    $stmt->execute([$block,$fin,$dis,$id]);
    header('Location: /admin/orgs?saved=1'); exit;
  }

  private function ensureInternal(){
    if (!Auth::validateSession() || ($_SESSION['user']['role'] ?? null) !== 'INTERNAL_ADMIN'){ http_response_code(403); exit('Forbidden'); }
  }
  public function users(){
    $this->ensureInternal();
    $stmt = DB::pdo()->query("SELECT u.*, o.name AS org_name, s.name AS service_name FROM users u LEFT JOIN organisations o ON o.id=u.organisation_id LEFT JOIN services s ON s.id=u.service_id ORDER BY u.created_at DESC");
    $users = $stmt->fetchAll();
    view('admin/users',['title'=>'Users','users'=>$users]);
  }
  public function flags(){
    $this->ensureInternal();
    $stmt = DB::pdo()->query("SELECT f.*, t.first_name, t.last_name FROM tenant_flags f JOIN tenants t ON t.id=f.tenant_id ORDER BY f.created_at DESC");
    $flags = $stmt->fetchAll();
    view('admin/flags',['title'=>'Tenant Flags','flags'=>$flags]);
  }
}
