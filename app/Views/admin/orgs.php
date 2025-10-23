<h1 class="h4 mb-3">Organisations</h1>
<?php if (!empty($_GET['saved'])): ?><div class="alert alert-success">Saved.</div><?php endif; ?>
<table class="table table-striped align-middle">
  <thead><tr><th>Name</th><th>Block User Create</th><th>Financial Stop</th><th>Disabled</th><th></th></tr></thead>
  <tbody>
  <?php foreach (($orgs??[]) as $o): ?>
    <tr>
      <td><?= htmlspecialchars($o['name']) ?></td>
      <td><?= ($o['block_user_creation']?'Yes':'No') ?></td>
      <td><?= ($o['financial_stop']?'Yes':'No') ?></td>
      <td><?= ($o['is_disabled']?'Yes':'No') ?></td>
      <td><a class="btn btn-sm btn-outline-light" href="/admin/org-edit?id=<?= urlencode($o['id']) ?>">Edit</a></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
