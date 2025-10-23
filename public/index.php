<?php
require_once __DIR__ . '/../bootstrap/app.php';

use App\Controllers\AuthController;
use App\Controllers\BookingController;
use App\Controllers\AdminController;
use App\Controllers\SettingsController;
use App\Controllers\OrgUsersController;
use App\Models\Auth;

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$auth = new AuthController();
$book = new BookingController();
$admin = new AdminController();
$settings = new SettingsController();
$orgUsers = new OrgUsersController();

$publicPaths = [
  '/auth/login',
  '/auth/verify',
  '/auth/password-reset',
  '/auth/password-reset/verify',
  '/login.php',
];

$requiresAuth = !in_array($path, $publicPaths, true);
if ($requiresAuth) {
  if (!Auth::validateSession()) {
    redirect('/auth/login');
  }
} else {
  if (!empty($_SESSION['user'])) {
    Auth::validateSession();
  }
}

switch ($path) {
  case '/':
    if (!isset($_SESSION['user'])) { header('Location: /auth/login'); exit; }
    header('Location: /bookings'); exit;
  case '/auth/login': $_SERVER['REQUEST_METHOD']==='POST' ? $auth->login() : $auth->loginForm(); break;
  case '/auth/verify': $_SERVER['REQUEST_METHOD']==='POST' ? $auth->verify() : $auth->verifyForm(); break;
  case '/auth/logout': $auth->logout(); break;
  case '/auth/password-reset': $_SERVER['REQUEST_METHOD']==='POST' ? $auth->resetRequest() : $auth->resetForm(); break;
  case '/auth/password-reset/verify': $_SERVER['REQUEST_METHOD']==='POST' ? $auth->resetVerify() : $auth->resetVerifyForm(); break;

  case '/bookings': $book->index(); break;
  case '/bookings/new': $_SERVER['REQUEST_METHOD']==='POST' ? $book->create() : $book->new(); break;
  case '/bookings/view': $book->view(); break;
  case '/bookings/approve': $book->approve(); break;
  case '/bookings/window': $book->window(); break;
  case '/bookings/secure-room': $book->secureRoom(); break;
  case '/bookings/checkin': $book->checkin(); break;
  case '/bookings/end': $book->end(); break;

  case '/admin/dashboard': $admin->dashboard(); break;
  case '/admin/users': $admin->users(); break;
  case '/admin/flags': $admin->flags(); break;
  case '/admin/settings': $_SERVER['REQUEST_METHOD']==='POST' ? $settings->save() : $settings->form(); break;
  case '/admin/settings/save': $settings->save(); break;
  case '/admin/orgs': $admin->orgs(); break;
  case '/admin/org-edit': $admin->orgEdit(); break;
  case '/admin/org-save': $admin->orgSave(); break;
  case '/org/users': $orgUsers->list(); break;
  case '/org/users/create': $orgUsers->create(); break;
  case '/org/users/reset': $orgUsers->reset(); break;
  case '/org/users/deactivate': $orgUsers->deactivate(); break;

  default:
    http_response_code(404); echo "404 Not Found"; break;
}
