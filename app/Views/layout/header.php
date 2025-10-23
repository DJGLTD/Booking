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
    <a class="navbar-brand" href="<?= !empty($_SESSION['user']) ? '/bookings' : '/auth/login' ?>">
      <?= htmlspecialchars(app_name()) ?>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNav">
      <div class="navbar-nav ms-auto align-items-lg-center">
        <?php if (!empty($_SESSION['user'])): ?>
          <?php if ($_SESSION['user']['role']==='INTERNAL_ADMIN'): ?>
            <a class="nav-link" href="/admin/dashboard">Dashboard</a>
            <a class="nav-link" href="/admin/settings">Settings</a>
          <?php endif; ?>
          <?php if (in_array($_SESSION['user']['role'], ['INTERNAL_ADMIN','ORG_ADMIN'])): ?>
            <a class="nav-link" href="/org/users">Users</a>
          <?php endif; ?>
          <form action="/auth/logout" method="post" class="ms-lg-3">
            <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
            <button class="btn btn-outline-light btn-sm">Logout</button>
          </form>
        <?php endif; ?>
      </div>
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
