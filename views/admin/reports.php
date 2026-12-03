<?php
$pageTitle = 'Reports & Analytics';
require VIEW_PATH . '/layouts/header.php';
?>

<div class="row g-4">
  <?php require VIEW_PATH . '/layouts/sidebar.php'; ?>

  <div class="col-lg-10">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2 class="fw-bold text-primary mb-0">Reports & Analytics</h2>
      <a href="<?= url('admin/reports/export') ?>" class="btn btn-success">
        ⬇️ Export CSV
      </a>
    </div>

    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
      <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100 text-white bg-primary p-3">
          <h6 class="text-uppercase opacity-75">Total Revenue</h6>
          <h2 class="mb-0 fw-bold"><?= number_format($revenue, 0) ?> RWF</h2>
        </div>
      </div>
      <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100 text-white bg-success p-3">
          <h6 class="text-uppercase opacity-75">Confirmed Bookings</h6>
          <h2 class="mb-0 fw-bold"><?= count($recentBookings) ?>+</h2>
        </div>
      </div>
    </div>

    <!-- Chart -->
    <div class="card border-0 shadow-sm mb-4">
      <div class="card-header bg-white fw-bold">Bookings by Route</div>
      <div class="card-body">
        <canvas id="routesChart" style="max-height: 300px;"></canvas>
      </div>
    </div>

    <!-- Recent Bookings Table -->
    <div class="card border-0 shadow-sm">
      <div class="card-header bg-white fw-bold">Recent Bookings</div>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th>Ref</th><th>Student</th><th>Route</th><th>Bus</th>
              <th>Seat</th><th>Booked At</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($recentBookings)): ?>
              <tr><td colspan="6" class="text-center text-muted py-4">No bookings yet.</td></tr>
            <?php else: foreach ($recentBookings as $b): ?>
              <tr>
                <td class="font-monospace small"><?= e($b['booking_ref']) ?></td>
                <td><?= e($b['full_name']) ?></td>
                <td><?= e($b['route_name']) ?></td>
                <td class="font-monospace"><?= e($b['plate_number']) ?></td>
                <td>#<?= (int) $b['seat_number'] ?></td>
                <td><?= date('d M Y, H:i', strtotime($b['booked_at'])) ?></td>
              </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Chart.js Script -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const ctx = document.getElementById('routesChart').getContext('2d');
    
    // Data from PHP
    const labels = <?= json_encode(array_column($routeStats, 'route_name')) ?>;
    const data = <?= json_encode(array_column($routeStats, 'total_bookings')) ?>;

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Number of Bookings',
                data: data,
                backgroundColor: 'rgba(13, 110, 253, 0.7)',
                borderColor: 'rgb(13, 110, 253)',
                borderWidth: 1,
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1 } }
            }
        }
    });
});
</script>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>