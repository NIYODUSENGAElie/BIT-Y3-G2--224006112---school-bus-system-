<?php
$pageTitle = 'Search Trips';
require VIEW_PATH . '/layouts/header.php';
?>

<div class="row g-4">
  <?php require VIEW_PATH . '/layouts/sidebar.php'; ?>

  <div class="col-lg-10">
    <h2 class="fw-bold text-primary mb-3">Search Trips</h2>

    <form method="get" action="<?= url('student/search') ?>" id="trip-search-form"
          class="card border-0 shadow-sm p-3 mb-4">
      <div class="row g-2 align-items-end">
        <div class="col-md-5">
          <label class="form-label small text-muted">Route</label>
          <select name="route_id" class="form-select">
            <option value="0">— All routes —</option>
            <?php foreach ($routes as $r): ?>
              <option value="<?= (int) $r['id'] ?>" <?= (int) $routeId === (int) $r['id'] ? 'selected' : '' ?>>
                <?= e($r['route_name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label small text-muted">Date</label>
          <input type="date" name="date" class="form-control" value="<?= e($date) ?>" min="<?= e(date('Y-m-d')) ?>" required>
        </div>
        <div class="col-md-3">
          <button class="btn btn-primary w-100">Search</button>
        </div>
      </div>
    </form>

    <div class="card border-0 shadow-sm p-3 mb-3">
      <label for="trip-live-filter" class="form-label small text-muted">Quick filter (route or bus plate)</label>
      <input type="search" id="trip-live-filter" class="form-control" placeholder="Type a route name or bus plate..." autocomplete="off">
      <div class="d-flex justify-content-between align-items-center mt-2 small text-muted">
        <span id="trip-result-count"><?= count($trips) ?> trip(s) shown</span>
        <span id="trip-loading" role="status" aria-live="polite"></span>
      </div>
    </div>

    <div class="card border-0 shadow-sm">
      <div class="table-responsive">
        <table class="table professional-table mb-0">
          <thead class="ttable-cardt">
            <tr>
              <th>Date</th><th>Dep → Arr</th><th>Route</th>
              <th>Bus</th><th>Fare</th><th>Seats</th><th class="text-end">Action</th>
            </tr>
          </thead>
          <tbody id="trip-results">
            <?php if (empty($trips)): ?>
              <tr><td colspan="7" class="text-center text-muted py-4">No trips match your search.</td></tr>
            <?php else: foreach ($trips as $t): ?>
              <?php $seatsLeft = (int) $t['seats_left']; ?>
              <tr data-search="<?= e(strtolower($t['route_name'] . ' ' . $t['origin'] . ' ' . $t['destination'] . ' ' . $t['plate_number'])) ?>">
                <td><?= e($t['trip_date']) ?></td>
                <td class="small"><?= e(substr($t['departure_time'],0,5)) ?> → <?= e(substr($t['arrival_time'],0,5)) ?></td>
                <td>
                  <div class="fw-semibold"><?= e($t['route_name']) ?></div>
                  <div class="small text-muted"><?= e($t['origin']) ?> → <?= e($t['destination']) ?></div>
                </td>
                <td class="font-monospace small"><?= e($t['plate_number']) ?></td>
                <td><?= number_format((float) $t['fare'], 0) ?> RWF</td>
                <td>
                  <span class="badge bg-<?= $seatsLeft > 0 ? 'success' : 'secondary' ?>">
                    <?= $seatsLeft ?>/<?= (int) $t['capacity'] ?>
                  </span>
                </td>
                <td class="text-end">
                  <?php if ($seatsLeft > 0): ?>
                    <a href="<?= url("student/book/{$t['id']}") ?>" class="btn btn-sm btn-primary">Book</a>
                  <?php else: ?>
                    <button class="btn btn-sm btn-secondary" disabled>Full</button>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<script>
  window.tripSearchApiUrl = <?= json_encode(url('api/trips'), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
  window.tripBookingUrlBase = <?= json_encode(url('student/book/'), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
</script>
<script src="<?= asset('js/trip-search.js') ?>"></script>
<?php require VIEW_PATH . '/layouts/footer.php'; ?>