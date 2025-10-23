<h1 class="h4 mb-3">Edit Organisation</h1>
<form method="post" action="/admin/org-save">
  <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
  <input type="hidden" name="id" value="<?= htmlspecialchars($org['id']) ?>">
  <div class="mb-3">
    <label class="form-label">Name</label>
    <input class="form-control" value="<?= htmlspecialchars($org['name']) ?>" disabled>
  </div>
  <div class="form-check form-switch mb-2">
    <input class="form-check-input" type="checkbox" id="block_user_creation" name="block_user_creation" <?= $org['block_user_creation']?'checked':'' ?>>
    <label class="form-check-label" for="block_user_creation">Block new organisation user creation</label>
  </div>
  <div class="form-check form-switch mb-2">
    <input class="form-check-input" type="checkbox" id="financial_stop" name="financial_stop" <?= $org['financial_stop']?'checked':'' ?>>
    <label class="form-check-label" for="financial_stop">Organisation on financial stop</label>
  </div>
  <div class="form-check form-switch mb-3">
    <input class="form-check-input" type="checkbox" id="is_disabled" name="is_disabled" <?= $org['is_disabled']?'checked':'' ?>>
    <label class="form-check-label" for="is_disabled">Organisation disabled</label>
  </div>
  <button class="btn btn-primary">Save</button>
  <a class="btn btn-secondary ms-2" href="/admin/orgs">Back</a>
</form>
