<div class="row g-4">
  <div class="col-12">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h2 class="h5 mb-0">Currently Logged In</h2>
        <span class="badge bg-secondary"><?= count($activeSessions) ?> active</span>
      </div>
      <div class="card-body p-0">
        <?php if (empty($activeSessions)): ?>
          <p class="p-3 mb-0 text-muted">No active sessions.</p>
        <?php else: ?>
        <div class="table-responsive">
          <table class="table table-striped mb-0 align-middle">
            <thead>
              <tr>
                <th scope="col">User</th>
                <th scope="col">Email</th>
                <th scope="col">Logged In</th>
                <th scope="col">Last Seen</th>
                <th scope="col">IP Address</th>
                <th scope="col">User Agent</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($activeSessions as $session): ?>
              <tr>
                <td><?= htmlspecialchars($session['name']) ?></td>
                <td><?= htmlspecialchars($session['work_email']) ?></td>
                <td><?= htmlspecialchars($session['logged_in_at']) ?></td>
                <td><?= htmlspecialchars($session['last_seen_at']) ?></td>
                <td><?= htmlspecialchars($session['last_ip_address'] ?? $session['ip_address'] ?? '') ?></td>
                <td class="small text-break" style="max-width: 280px;">
                  <?= htmlspecialchars($session['user_agent'] ?? '') ?>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h2 class="h5 mb-0">Recent Logins</h2>
      </div>
      <div class="card-body p-0">
        <?php if (empty($recentLogins)): ?>
          <p class="p-3 mb-0 text-muted">No login activity recorded.</p>
        <?php else: ?>
        <div class="table-responsive">
          <table class="table table-hover mb-0 align-middle">
            <thead>
              <tr>
                <th scope="col">User</th>
                <th scope="col">Email</th>
                <th scope="col">Last Login</th>
                <th scope="col">IP Address</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($recentLogins as $user): ?>
              <tr>
                <td><?= htmlspecialchars($user['name']) ?></td>
                <td><?= htmlspecialchars($user['work_email']) ?></td>
                <td>
                  <?php if (!empty($user['last_login_at'])): ?>
                    <?= htmlspecialchars($user['last_login_at']) ?>
                  <?php else: ?>
                    <span class="text-muted">Never</span>
                  <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($user['last_login_ip'] ?? '') ?></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
