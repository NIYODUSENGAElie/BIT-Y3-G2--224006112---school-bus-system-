<?php
$pageTitle = 'Track Bus';
require VIEW_PATH . '/layouts/header.php';
?>

<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<div class="row g-4">
  <?php require VIEW_PATH . '/layouts/sidebar.php'; ?>

  <div class="col-lg-10">
    <h2 class="fw-bold text-primary mb-3">Track Your Bus</h2>

    <?php if (empty($myBuses)): ?>
      <div class="alert alert-info">
        You don't have any active bookings right now, so there are no buses to track.
        <a href="<?= url('student/search') ?>" class="alert-link">Book a trip first.</a>
      </div>
    <?php else: ?>
      <div class="mb-3">
        <select id="bus-selector" class="form-select w-auto d-inline-block">
          <?php foreach ($myBuses as $b): ?>
            <option value="<?= (int) $b['id'] ?>"><?= e($b['plate_number']) ?> (<?= e($b['route_name']) ?>)</option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="card border-0 shadow-sm p-2">
        <div id="map" style="height: 600px; width: 100%; border-radius: .5rem;"></div>
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    window.isAdminMap = false;
    // Initial API URL uses the first bus in the list
    window.apiUrl = "<?= url('api/tracking?bus_id=' . ($myBuses[0]['id'] ?? 0)) ?>";
    window.apiBaseUrl = "<?= url('api/tracking?bus_id=') ?>";
</script>
<script src="<?= asset('js/tracking.js') ?>"></script>
<?php require VIEW_PATH . '/layouts/footer.php'; ?>