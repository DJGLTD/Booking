<h1 class="h4 mb-3">Tenant Flags (Internal)</h1>
<table class="table table-striped"><thead><tr><th>Tenant</th><th>Reason</th><th>Notes</th><th>Created</th></tr></thead><tbody>
<?php foreach(($flags??[]) as $f): ?>
<tr><td><?= htmlspecialchars($f['first_name'].' '.$f['last_name']) ?></td><td><?= htmlspecialchars($f['reason']) ?></td><td><?= htmlspecialchars($f['notes'] ?? '') ?></td><td><?= htmlspecialchars($f['created_at']) ?></td></tr>
<?php endforeach; ?>
</tbody></table>
