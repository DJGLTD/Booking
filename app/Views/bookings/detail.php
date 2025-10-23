<h1 class="h4 mb-3">Booking</h1>
<div class="card mb-3"><div class="card-body">
  <div class="row">
    <div class="col-md-4">
      <div><strong>Tenant:</strong> <?= htmlspecialchars($b['first_name'].' '.$b['last_name']) ?></div>
      <div><strong>Room type:</strong> <?= htmlspecialchars($b['room_type']) ?></div>
      <div><strong>Status:</strong> <span class="badge bg-info"><?= htmlspecialchars($b['state']) ?></span></div>
    </div>
    <div class="col-md-8">
      <form method="post" action="/bookings/approve" class="row g-2">
        <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
        <input type="hidden" name="id" value="<?= htmlspecialchars($b['id']) ?>">
        <div class="col-auto"><label class="form-label">Weekly rate (GBP)</label><input name="weeklyRate" type="number" step="0.01" class="form-control" required></div>
        <div class="col-auto align-self-end"><button class="btn btn-outline-success">Approve + Set Rate</button></div>
      </form>
      <hr>
      <form method="post" action="/bookings/window" class="row g-2">
        <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
        <input type="hidden" name="id" value="<?= htmlspecialchars($b['id']) ?>">
        <div class="col-auto"><label class="form-label">Window start</label><input name="windowStart" type="datetime-local" class="form-control" required></div>
        <div class="col-auto"><label class="form-label">Window end</label><input name="windowEnd" type="datetime-local" class="form-control" required></div>
        <div class="col-auto align-self-end"><button class="btn btn-outline-primary">Set Window</button></div>
      </form>
      <hr>
      <form method="post" action="/bookings/secure-room" class="d-inline">
        <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
        <input type="hidden" name="id" value="<?= htmlspecialchars($b['id']) ?>">
        <button class="btn btn-warning">Secure Room (charge 1 night)</button>
      </form>
      <form method="post" action="/bookings/checkin" class="d-inline ms-2">
        <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
        <input type="hidden" name="id" value="<?= htmlspecialchars($b['id']) ?>">
        <button class="btn btn-success">Check-in</button>
      </form>
      <form method="post" action="/bookings/end" class="d-inline ms-2">
        <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
        <input type="hidden" name="id" value="<?= htmlspecialchars($b['id']) ?>">
        <input type="date" name="endDate" class="form-control d-inline w-auto">
        <button class="btn btn-danger ms-1">End Booking</button>
      </form>
    </div>
  </div>
</div></div>
