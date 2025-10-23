<h1 class="h4 mb-3">Users (Internal)</h1>
<table class="table table-striped"><thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Org</th><th>Service</th></tr></thead><tbody>
<?php foreach(($users??[]) as $u): ?>
<tr><td><?= htmlspecialchars($u['name']) ?></td><td><?= htmlspecialchars($u['work_email']) ?></td><td><?= htmlspecialchars($u['role']) ?></td><td><?= htmlspecialchars($u['org_name'] ?? '-') ?></td><td><?= htmlspecialchars($u['service_name'] ?? '-') ?></td></tr>
<?php endforeach; ?>
</tbody></table>
