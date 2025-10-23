<?php
namespace App\Controllers;
class SettingsController {
  private function ensureInternal(){
    if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'INTERNAL_ADMIN'){
      http_response_code(403); exit('Forbidden');
    }
  }
  public function form(){
    $this->ensureInternal();
    $current = app_name();
    view('admin/settings', ['title'=>'Settings','appName'=>$current, 'saved'=>$_GET['saved']??null]);
  }
  public function save(){
    $this->ensureInternal();
    if (!csrf_validate($_POST['_csrf'] ?? '')){ http_response_code(403); exit('Invalid CSRF'); }
    $name = trim($_POST['APP_NAME'] ?? '');
    if ($name === '') $name = 'Booking Portal';
    $file = __DIR__ . '/../../storage/config.json';
    file_put_contents($file, json_encode(['APP_NAME'=>$name], JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));
    header('Location: /admin/settings?saved=1'); exit;
  }
}
