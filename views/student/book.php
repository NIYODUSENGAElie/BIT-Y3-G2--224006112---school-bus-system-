<?php
$pageTitle = 'Book Seat';
require VIEW_PATH . '/layouts/header.php';

$takenSet = array_flip($takenSeats);
$capacity = (int) $trip['capacity'];

// Layout: 4 seats per row with an aisle after the 2nd seat
$cols = 4;
$rows = (int) ceil($capacity / $cols);
?>

<div class="row g-4">
  <?php require VIEW_PATH . '/layouts/sidebar.php'; ?>

  <div class="col-lg-10">
    <h2 class="fw-bold text-primary mb-3">Book a seat</h2>

    <div class="card border-0 shadow-sm mb-4">
      <div class="card-body">
        <div class="row g-3">
          <div class="col-md-4">
            <div class="text-muted small">Route</div>
            <div class="fw-semibold"><?= e($trip['route_name']) ?></div>
            <div class="small text-muted"><?= e($trip['origin']) ?> → <?= e($trip['destination']) ?></div>
          </div>
          <div class="col-md-3">
            <div class="text-muted small">Date</div>
            <div class="fw-semibold"><?= e($trip['trip_date']) ?></div>
          </div>
          <div class="col-md-2">
            <div class="text-muted small">Departs</div>
            <div class="fw-semibold"><?= e(substr($trip['departure_time'],0,5)) ?></div>
          </div>
          <div class="col-md-2">
            <div class="text-muted small">Fare</div>
            <div class="fw-semibold"><?= number_format((float) $trip['fare'], 0) ?> RWF</div>
          </div>
          <div class="col-md-1">
            <div class="text-muted small">Bus</div>
            <div class="fw-semibold font-monospace small"><?= e($trip['plate_number']) ?></div>
          </div>
        </div>
      </div>
    </div>

    <?php if ($alreadyBooked): ?>
      <div class="alert alert-info">
        You already have a confirmed booking on this trip.
        <a href="<?= url('student/bookings') ?>" class="alert-link">View my bookings</a>.
      </div>
    <?php else: ?>

    <form method="post" action="<?= url("student/book/{$trip['id']}") ?>" id="booking-form"
          class="card border-0 shadow-sm p-4">
      <?= CSRF::field() ?>
      <input type="hidden" name="seat_number" id="seat_number" value="">

      <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0 fw-bold">Pick your seat</h5>
        <div class="small">
          <span class="badge bg-success">Free</span>
          <span class="badge bg-secondary">Taken</span>
          <span class="badge bg-primary">Your pick</span>
        </div>
      </div>

      <div class="seat-grid mb-4">
        <?php for ($r = 0; $r < $rows; $r++): ?>
          <div class="seat-row">
            <?php for ($c = 0; $c < $cols; $c++): ?>
              <?php $seatNo = $r * $cols + $c + 1; if ($seatNo > $capacity) break; ?>
              <?php $isTaken = isset($takenSet[$seatNo]); ?>
              <?php if ($c === 2): ?>
                <span class="seat-aisle"></span>
              <?php endif; ?>
              <button type="button"
                      class="seat-btn <?= $isTaken ? 'taken' : 'free' ?>"
                      data-seat="<?= $seatNo ?>"
                      <?= $isTaken ? 'disabled' : '' ?>>
                <?= $seatNo ?>
              </button>
            <?php endfor; ?>
          </div>
        <?php endfor; ?>
      </div>

      <div class="d-flex justify-content-between align-items-center">
        <div class="text-muted">
          Selected: <span id="selected-seat" class="fw-bold text-primary">—</span>
          &nbsp;|&nbsp; Fare: <span class="fw-bold"><?= number_format((float) $trip['fare'], 0) ?> RWF</span>
        </div>
        <button class="btn btn-primary px-4" id="confirm-btn" disabled>Confirm booking</button>
      </div>
    </form>

    <?php endif; ?>

    <a href="<?= url('student/search') ?>" class="btn btn-link mt-3">← Back to search</a>
  </div>
</div>

<script src="<?= asset('js/booking.js') ?>"></script>
<?php require VIEW_PATH . '/layouts/footer.php'; ?>