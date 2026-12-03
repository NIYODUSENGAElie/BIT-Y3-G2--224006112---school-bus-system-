<?php
declare(strict_types=1);

final class TripController
{
    private const STATUSES = ['scheduled','ongoing','completed','cancelled'];

    public function index(): void
    {
        $roles = ['admin'];
        require APP_PATH . '/middleware/require_role.php';

        $trips = Trip::all();
        require VIEW_PATH . '/admin/trips/index.php';
    }

    public function create(): void
    {
        $roles = ['admin'];
        require APP_PATH . '/middleware/require_role.php';

        $record  = null;
        $buses   = Trip::busesList();
        $routes  = Trip::routesList();
        $errors  = $_SESSION['_errors'] ?? [];
        unset($_SESSION['_errors']);
        require VIEW_PATH . '/admin/trips/form.php';
    }

    public function store(): void
    {
        $roles = ['admin'];
        require APP_PATH . '/middleware/require_role.php';
        CSRF::checkOrFail();

        $data   = $this->collect();
        $errors = $this->validate($data, null);

        if ($errors) {
            $_SESSION['_old']    = $data;
            $_SESSION['_errors'] = $errors;
            Response::redirect('admin/trips/create');
        }

        Trip::create($data);
        Flash::set('success', 'Trip scheduled.');
        Response::redirect('admin/trips');
    }

    public function edit(int $id): void
    {
        $roles = ['admin'];
        require APP_PATH . '/middleware/require_role.php';

        $record = Trip::find($id);
        if (!$record) Response::abort(404, 'Trip not found');

        $buses   = Trip::busesList();
        $routes  = Trip::routesList();
        $errors  = $_SESSION['_errors'] ?? [];
        unset($_SESSION['_errors']);
        require VIEW_PATH . '/admin/trips/form.php';
    }

    public function update(int $id): void
    {
        $roles = ['admin'];
        require APP_PATH . '/middleware/require_role.php';
        CSRF::checkOrFail();

        $record = Trip::find($id);
        if (!$record) Response::abort(404, 'Trip not found');

        $data   = $this->collect();
        $errors = $this->validate($data, $id);

        if ($errors) {
            $_SESSION['_old']    = $data;
            $_SESSION['_errors'] = $errors;
            Response::redirect("admin/trips/{$id}/edit");
        }

        Trip::update($id, $data);
        Flash::set('success', 'Trip updated.');
        Response::redirect('admin/trips');
    }

    public function destroy(int $id): void
    {
        $roles = ['admin'];
        require APP_PATH . '/middleware/require_role.php';
        CSRF::checkOrFail();

        if (!Trip::find($id)) Response::abort(404, 'Trip not found');

        if (Trip::hasActiveBookings($id)) {
            Flash::set('danger', 'Cannot delete: this trip has confirmed bookings. Cancel the trip instead.');
            Response::redirect('admin/trips');
        }

        Trip::delete($id);
        Flash::set('success', 'Trip deleted.');
        Response::redirect('admin/trips');
    }

    // ---------- helpers ----------
    private function collect(): array
    {
        $busId   = (int) ($_POST['bus_id']   ?? 0);
        $routeId = (int) ($_POST['route_id'] ?? 0);

        return [
            'bus_id'         => $busId,
            'route_id'       => $routeId,
            'trip_date'      => (string) ($_POST['trip_date'] ?? ''),
            'departure_time' => (string) ($_POST['departure_time'] ?? ''),
            'arrival_time'   => (string) ($_POST['arrival_time'] ?? ''),
            'status'         => (string) ($_POST['status'] ?? 'scheduled'),
        ];
    }

    private function validate(array $d, ?int $ignoreId): array
    {
        $errors = [];

        if ($d['bus_id'] <= 0)   $errors['bus_id'][]   = 'Select a bus.';
        if ($d['route_id'] <= 0) $errors['route_id'][] = 'Select a route.';
        if (!$this->validDate($d['trip_date'])) $errors['trip_date'][] = 'Invalid date.';
        if (!$this->validTime($d['departure_time'])) $errors['departure_time'][] = 'Invalid departure time.';
        if (!$this->validTime($d['arrival_time']))   $errors['arrival_time'][]   = 'Invalid arrival time.';

        if ($this->validTime($d['departure_time']) && $this->validTime($d['arrival_time'])
            && $d['arrival_time'] <= $d['departure_time']) {
            $errors['arrival_time'][] = 'Arrival must be after departure.';
        }

        if (!in_array($d['status'], self::STATUSES, true)) {
            $errors['status'][] = 'Invalid status.';
        }

        if (empty($errors['bus_id']) && empty($errors['trip_date'])
            && empty($errors['departure_time']) && empty($errors['arrival_time'])) {
            if (Trip::busConflict($d['bus_id'], $d['trip_date'],
                                  $d['departure_time'], $d['arrival_time'], $ignoreId)) {
                $errors['bus_id'][] = 'This bus already has a trip overlapping that time.';
            }
        }
        return $errors;
    }

    private function validDate(string $s): bool
    {
        $dt = DateTime::createFromFormat('Y-m-d', $s);
        return $dt && $dt->format('Y-m-d') === $s;
    }

    private function validTime(string $s): bool
    {
        return (bool) preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $s);
    }
}