<h1 class="h4 mb-3">Organisation Users</h1>
<?php if (!empty($_GET['saved'])): ?><div class="alert alert-success">Saved.</div><?php endif; ?>
<?php if (!empty($_GET['reset'])): ?><div class="alert alert-info">Reset email sent.</div><?php endif; ?>
<?php if (!empty($error)): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<?php if (!empty($flags['block_user_creation']) && $flags['block_user_creation']): ?>
  <div class="alert alert-warning">User creation is currently blocked for your organisation.</div>
<?php endif; ?>

<form method="post" action="/org/users/create" class="row g-2 mb-4">
  <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
  <div class="col-md-3"><input name="name" class="form-control" placeholder="Full name" required></div>
  <div class="col-md-3"><input name="email" type="email" class="form-control" placeholder="Work email" required></div>
  <div class="col-md-3">
    <select name="role" class="form-select">
      <option value="ORG_USER">Org User</option>
      <option value="ORG_BOOKING_ADMIN">Org Booking Admin</option>
      <option value="ORG_ADMIN">Org Admin</option>
    </select>
  </div>
  <div class="col-md-3">
    <button class="btn btn-primary" <?= !empty($flags['block_user_creation']) && $flags['block_user_creation'] ? 'disabled' : '' ?>>Add user</button>
  </div>
</form>

<table class="table table-striped align-middle">
  <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach (($users ?? []) as $u): ?>
    <tr>
      <td><?= htmlspecialchars($u['name']) ?></td>
      <td><?= htmlspecialchars($u['work_email']) ?></td>
      <td><?= htmlspecialchars($u['role']) ?></td>
      <td><?= $u['is_active'] ? 'Active' : 'Inactive' ?></td>
      <td>
        <form method="post" action="/org/users/reset" class="d-inline">
          <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
          <input type="hidden" name="id" value="<?= htmlspecialchars($u['id']) ?>">
          <button class="btn btn-sm btn-outline-secondary">Send reset code</button>
        </form>
        <?php if ($u['is_active']): ?>
        <form method="post" action="/org/users/deactivate" class="d-inline ms-1">
          <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
          <input type="hidden" name="id" value="<?= htmlspecialchars($u['id']) ?>">
          <button class="btn btn-sm btn-outline-danger">Deactivate</button>
        </form>
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
