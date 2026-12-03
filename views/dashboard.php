
<?php

$pageTitle = 'Admin Dashboard';

require VIEW_PATH . '/layouts/header.php';

?>

<div class="row g-4">

    <?php require VIEW_PATH . '/layouts/sidebar.php'; ?>

    <div class="col-lg-10">

        <!-- Dashboard Heading -->
        <div class="mb-4">

            <p class="eyebrow mb-1">Administration Portal</p>

            <h1 class="mb-1"
                style="font-size: 1.8rem; font-weight: 700; color: #111827;">
                Admin Dashboard
            </h1>

            <p class="text-muted small mb-0">
                Overview of school bus transportation management.
            </p>

        </div>


        <!-- Statistics -->
        <div class="row g-4 mb-4">

            <?php
            $cards = [
                ['Total Users', $stats['users'] ?? 0],
                ['Total Routes', $stats['routes'] ?? 0],
                ['Total Buses', $stats['buses'] ?? 0],
                ['Total Bookings', $stats['bookings'] ?? 0],
            ];

            foreach ($cards as [$label, $value]):
            ?>

                <div class="col-6 col-md-3">

                    <div class="py-2">

                        <p class="eyebrow mb-2">
                            <?= e($label) ?>
                        </p>

                        <h2 class="mb-0"
                            style="font-size: 2rem; font-weight: 800; color: #16324f;">
                            <?= (int) $value ?>
                        </h2>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>


        <!-- Recent Bookings -->
        <div class="table-card mb-4">

            <div class="table-header d-flex justify-content-between align-items-center">

                <h3>Recent Bookings</h3>

                <a href="<?= url('admin/bookings') ?>"
                   class="small text-decoration-none"
                   style="color: #2563eb; font-weight: 500;">

                    View all →

                </a>

            </div>

            <div class="table-responsive">

                <table class="table professional-table">

                    <thead>
                        <tr>
                            <th>Student Name</th>
                            <th>Route</th>
                            <th>Bus</th>
                            <th>Seat</th>
                            <th>Booking Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (empty($recentBookings)): ?>

                            <tr>
                                <td colspan="6"
                                    class="text-center py-4"
                                    style="color: #6b7280;">

                                    No bookings available yet.

                                </td>
                            </tr>

                        <?php else: ?>

                            <?php foreach ($recentBookings as $b): ?>

                                <tr>

                                    <td>
                                        <strong>
                                            <?= e($b['student_name']) ?>
                                        </strong>
                                    </td>

                                    <td>
                                        <?= e($b['route_name']) ?>
                                    </td>

                                    <td>
                                        <?= e($b['plate_no']) ?>
                                    </td>

                                    <td>
                                        #<?= (int) $b['seat_no'] ?>
                                    </td>

                                    <td>
                                        <?= e($b['booking_date']) ?>
                                    </td>

                                    <td>

                                        <?php if ($b['status'] === 'confirmed'): ?>

                                            <span class="badge bg-success">
                                                Confirmed
                                            </span>

                                        <?php elseif ($b['status'] === 'cancelled'): ?>

                                            <span class="badge bg-danger">
                                                Cancelled
                                            </span>

                                        <?php else: ?>

                                            <span class="badge bg-secondary">
                                                <?= e(ucfirst($b['status'])) ?>
                                            </span>

                                        <?php endif; ?>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>


        <!-- Upcoming Trips -->
        <div class="table-card mb-4">

            <div class="table-header d-flex justify-content-between align-items-center">

                <h3>Upcoming Trips</h3>

                <a href="<?= url('admin/trips') ?>"
                   class="small text-decoration-none"
                   style="color: #2563eb; font-weight: 500;">

                    View all →

                </a>

            </div>

            <div class="table-responsive">

                <table class="table professional-tabl">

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

                            <tr>
                                <td colspan="5"
                                    class="text-center py-4"
                                    style="color: #6b7280;">

                                    No upcoming trips.

                                </td>
                            </tr>

                        <?php else: ?>

                            <?php foreach ($upcomingTrips as $t): ?>

                                <tr>

                                    <td>
                                        <?= e($t['trip_date']) ?>
                                    </td>

                                    <td>
                                        <?= e(substr($t['departure_time'], 0, 5)) ?>
                                    </td>

                                    <td>
                                        <span class="badge-route">
                                            <?= e($t['route_name']) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?= e($t['plate_number']) ?>
                                    </td>

                                    <td>
                                        <?= (int) $t['capacity'] ?>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>
