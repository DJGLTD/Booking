<?php include __DIR__ . '/../layout/auth_header.php'; ?>
<div class="card shadow auth-card"><div class="card-body">
<h1 class="h4 mb-3">Sign in</h1>
<?php if (!empty($error)): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="post" action="<?= htmlspecialchars($action ?? '/auth/login', ENT_QUOTES) ?>">
  <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
  <div class="mb-3"><label class="form-label">Work Email</label><input name="email" type="email" class="form-control" required></div>
  <div class="mb-3"><label class="form-label">Password</label><input name="password" type="password" class="form-control" required></div>
  <div class="d-flex justify-content-between"><button class="btn btn-primary">Continue</button>
    <a href="/auth/password-reset" class="btn btn-link">Forgot password?</a></div>
</form>

</div></div>
<?php include __DIR__ . '/../layout/auth_footer.php'; ?>
