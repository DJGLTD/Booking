<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h4">Bookings</h1>
  <a class="btn btn-primary" href="/bookings/new">New Booking Request</a>
</div>
<table class="table table-striped align-middle">
  <thead><tr><th>Tenant</th><th>Room Type</th><th>Status</th><th>Requested</th><th></th></tr></thead>
  <tbody>
  <?php foreach (($bookings ?? []) as $b): ?>
    <tr>
      <td><?= htmlspecialchars($b['first_name'].' '.$b['last_name']) ?></td>
      <td><?= htmlspecialchars($b['room_type']) ?></td>
      <td><span class="badge bg-info"><?= htmlspecialchars($b['state']) ?></span></td>
      <td><?= htmlspecialchars($b['requested_at']) ?></td>
      <td><a class="btn btn-sm btn-outline-light" href="/bookings/view?id=<?= urlencode($b['id']) ?>">Open</a></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
