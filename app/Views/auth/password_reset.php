<?php include __DIR__ . '/../layout/auth_header.php'; ?>
<div class="card shadow auth-card"><div class="card-body">
<h1 class="h4 mb-3">Password reset</h1>
<?php if (!empty($info)): ?><div class="alert alert-info"><?= htmlspecialchars($info) ?></div><?php endif; ?>
<form method="post" action="/auth/password-reset">
  <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
  <div class="mb-3"><label class="form-label">Work Email</label><input name="email" type="email" class="form-control" required></div>
  <button class="btn btn-primary">Send reset code</button>
</form>
<hr>
<form method="get" action="/auth/password-reset/verify"><button class="btn btn-outline-secondary mt-2">Enter code</button></form>

</div></div>
<?php include __DIR__ . '/../layout/auth_footer.php'; ?>
