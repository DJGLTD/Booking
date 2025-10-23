<?php include __DIR__ . '/../layout/auth_header.php'; ?>
<div class="card shadow auth-card"><div class="card-body">
<h1 class="h4 mb-3">Enter reset code</h1>
<?php if (!empty($error)): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="post" action="/auth/password-reset/verify">
  <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
  <div class="mb-3"><label class="form-label">Work Email</label><input name="email" type="email" class="form-control" required></div>
  <div class="mb-3"><label class="form-label">Reset code</label><input name="code" class="form-control" required></div>
  <div class="mb-3"><label class="form-label">New password</label><input name="newPassword" type="password" class="form-control" required></div>
  <button class="btn btn-primary">Set new password</button>
</form>

</div></div>
<?php include __DIR__ . '/../layout/auth_footer.php'; ?>
