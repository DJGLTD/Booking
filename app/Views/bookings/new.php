<h1 class="h4 mb-3">New Booking Request</h1>
<form method="post" action="/bookings/new">
  <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
  <div class="row g-3">
    <div class="col-md-4"><label class="form-label">First name</label><input name="firstName" class="form-control" required></div>
    <div class="col-md-4"><label class="form-label">Last name</label><input name="lastName" class="form-control" required></div>
    <div class="col-md-4"><label class="form-label">Date of birth</label><input name="dob" type="date" class="form-control" required></div>
    <div class="col-md-6"><label class="form-label">Room type</label>
      <select name="roomType" class="form-select" required>
        <option value="standard">Standard</option>
        <option value="family">Family</option>
        <option value="accessible">Accessible</option>
      </select>
    </div>
    <div class="col-md-6"><label class="form-label">National Insurance number (optional)</label><input name="niNumber" class="form-control"></div>
  </div>
  <div class="mt-3"><button class="btn btn-primary">Submit request</button></div>
</form>
