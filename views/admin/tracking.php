<?php
$pageTitle = 'Live Map';
require VIEW_PATH . '/layouts/header.php';
?>

<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<div class="row g-4">
  <?php require VIEW_PATH . '/layouts/sidebar.php'; ?>

  <div class="col-lg-10">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2 class="fw-bold text-primary mb-0">Live Bus Tracking</h2>
      <span class="badge bg-success" id="live-status">● Live</span>
    </div>
    
    <div class="card border-0 shadow-sm p-2">
      <div id="map" style="height: 600px; width: 100%; border-radius: .5rem;"></div>
    </div>
    <p class="text-muted small mt-2">Showing all active buses. Updates automatically every 5 seconds.</p>
  </div>
</div>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    window.isAdminMap = true; // Used by tracking.js
    window.apiUrl = "<?= url('api/tracking?bus_id=0') ?>";
</script>
<script src="<?= asset('js/tracking.js') ?>"></script>
<?php require VIEW_PATH . '/layouts/footer.php'; ?>