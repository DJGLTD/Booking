<?php include __DIR__ . '/../layout/auth_header.php'; ?>
<div class="card shadow auth-card"><div class="card-body">
<h1 class="h4 mb-3">Enter verification code</h1>
<?php if (!empty($error)): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="post" action="/auth/verify">
  <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
  <div class="mb-3"><label class="form-label">One-time code</label><input name="code" class="form-control" required></div>
  <button class="btn btn-primary">Verify</button>
</form>

</div></div>
<?php include __DIR__ . '/../layout/auth_footer.php'; ?>
