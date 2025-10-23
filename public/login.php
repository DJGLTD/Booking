<?php
require_once __DIR__ . '/../bootstrap/app.php';

use App\Controllers\AuthController;
use App\Models\Auth;

$auth = new AuthController();
$auth->setLoginAction('/login.php');

if (!empty($_SESSION['user']) && Auth::validateSession()) {
    redirect('/bookings');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $auth->login();
    return;
}

$auth->loginForm();
