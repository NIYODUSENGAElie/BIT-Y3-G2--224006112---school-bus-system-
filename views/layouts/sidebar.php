<?php
$role = Auth::role();
$current = trim(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?? '', '/');
$current = preg_replace('#^school-bus-system/public/?#', '', $current) ?: '';

$isActive = fn(string $prefix) => str_starts_with($current, $prefix) ? 'active' : '';

$menus = [
    'admin' => [
        ['label' => 'Dashboard',       'href' => 'admin/dashboard'],
        ['label' => 'Users',           'href' => 'admin/users'],
        ['label' => 'Routes',          'href' => 'admin/routes'],
        ['label' => 'Buses',           'href' => 'admin/buses'],
        ['label' => 'Trips',           'href' => 'admin/trips'],
        ['label' => 'Reports',         'href' => 'admin/reports'],
        ['label' => 'Live Map',        'href' => 'admin/tracking'],
    ],
    'driver' => [
        ['label' => 'Dashboard',       'href' => 'driver/dashboard'],
        ['label' => 'Broadcast GPS',   'href' => 'driver/location'],
    ],
    'student' => [
        ['label' => 'Dashboard',       'href' => 'student/dashboard'],
        ['label' => 'Search Trips',    'href' => 'student/search'],
        ['label' => 'My Bookings',     'href' => 'student/bookings'],
        ['label' => 'Track Bus',       'href' => 'student/tracking'],
    ],
];
?>

<div class="col-lg-2 mb-4">
  <div class="sidebar-menu">
    <?php foreach ($menus[$role] ?? [] as $item): ?>
      <a href="<?= url($item['href']) ?>" class="<?= $isActive($item['href']) ?>">
        <?= e($item['label']) ?>
      </a>
    <?php endforeach; ?>
  </div>
</div>