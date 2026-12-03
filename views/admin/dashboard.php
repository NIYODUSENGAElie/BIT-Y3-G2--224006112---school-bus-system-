<?php
$pageTitle = 'Admin Dashboard';
require VIEW_PATH . '/layouts/header.php';
?>

<div class="row g-4">
  <?php require VIEW_PATH . '/layouts/sidebar.php'; ?>

  <div class="col-lg-10">
    
    <!-- Header section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <p class="eyebrow mb-1">Overview</p>
        <h1 class="mb-0" style="font-size: 1.8rem; font-weight: 700; color: #111827;">Admin Dashboard</h1>
      </div>
    </div>

    <!-- Stats Grid -->
    <div class="row g-3 mb-4">
      <?php
      $cards = [
        ['Total Users',     $stats['users']],
        ['Students',        $stats['students']],
        ['Drivers',         $stats['drivers']],
        ['Routes',          $stats['routes']],
        ['Buses',           $stats['buses']],
        ['Trips Today',     $stats['trips_today']],
        ['Active Bookings', $stats['bookings']],
      ];
      foreach ($cards as [$label, $value]):
      ?>
      <div class="col-6 col-md-4 col-lg-3">
        <div class="stat-card">
          <div class="stat-label"><?= e($label) ?></div>
          <div class="stat-value"><?= (int) $value ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- Upcoming Trips Table -->
    <div class="table-card">
      <div class="table-header">
        <h3>Upcoming Trips</h3>
      </div>
      <div class="table-responsive">
        <table class="table professional-table mb-0">
          <thead>
            <tr>
              <th>Date</th>
              <th>Departure</th>
              <th>Route</th>
              <th>Bus</th>
              <th>Capacity</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($upcomingTrips)): ?>
              <tr><td colspan="5" class="text-center py-4" style="color: #6b7280;">No upcoming trips scheduled.</td></tr>
            <?php else: foreach ($upcomingTrips as $t): ?>
              <tr>
                <td><strong><?= e($t['trip_date']) ?></strong></td>
                <td><?= e(substr($t['departure_time'],0,5)) ?></td>
                <td><span class="badge-route"><?= e($t['route_name']) ?></span></td>
                <td><?= e($t['plate_number']) ?></td>
                <td><?= (int) $t['capacity'] ?> seats</td>
              </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
    
  </div>
</div>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>