<h1 class="h4 mb-3">Portal Settings</h1>
<?php if (!empty($saved)): ?><div class="alert alert-success">Settings saved.</div><?php endif; ?>
<form method="post" action="/admin/settings/save" class="row g-3">
  <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
  <div class="col-md-6">
    <label class="form-label">Application name</label>
    <input name="APP_NAME" class="form-control" value="<?= htmlspecialchars($appName ?? '') ?>" required>
    <div class="form-text">Shown in the navbar and page titles.</div>
  </div>
  <div class="col-12">
    <button class="btn btn-primary">Save</button>
  </div>
</form>
<hr>
<p class="text-muted small">This writes to <code>storage/config.json</code>. You can also set <code>APP_NAME</code> in <code>.env</code>; the UI setting takes priority.</p>
