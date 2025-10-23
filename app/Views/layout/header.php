<!doctype html>
<html lang="en" data-bs-theme="dark">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $title ?? app_name() ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark border-bottom">
  <div class="container-fluid">
    \1<?= htmlspecialchars(env(\'APP_NAME\',\'Booking Portal\')) ?>\3
    <div class="d-flex">
      <?php if (!empty($_SESSION['user'])): ?>
      <form action="/auth/logout" method="post" class="ms-2">
        <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
        <button class="btn btn-outline-light btn-sm">Logout</button>
      </form>
      <?php endif; ?>
    <div class="ms-3">
      <?php if (!empty($_SESSION['user']) && in_array($_SESSION['user']['role'],['INTERNAL_ADMIN','ORG_ADMIN'])): ?>
        <a href="/org/users" class="btn btn-outline-warning btn-sm me-2">Users</a>
      <?php endif; ?>
      <?php if (!empty($_SESSION['user']) && $_SESSION['user']['role']==='INTERNAL_ADMIN'): ?>
        <a href="/admin/settings" class="btn btn-outline-info btn-sm">Admin</a>
      <?php endif; ?>
    </div>
  </div>
</nav>
<?php $flags = current_org_flags(); ?>
<?php if (!empty($_SESSION['user']) && $_SESSION['user']['role']!=='INTERNAL_ADMIN' && ($flags['is_disabled']??0)): ?>
<div class="alert alert-danger m-0 rounded-0 text-center">Your organisation is disabled. Access is restricted. Please contact support.</div>
<?php endif; ?>
<?php if (!empty($_SESSION['user']) && ($flags['financial_stop']??0)): ?>
<div class="alert alert-warning m-0 rounded-0 text-center">Financial stop is active: new charges and approvals are blocked.</div>
<?php endif; ?>
<main class="container py-4">
