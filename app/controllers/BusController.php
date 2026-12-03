<?php
declare(strict_types=1);

final class BusController
{
    public function index(): void
    {
        $roles = ['admin'];
        require APP_PATH . '/middleware/require_role.php';

        $buses = Bus::all();
        require VIEW_PATH . '/admin/buses/index.php';
    }

    public function create(): void
    {
        $roles = ['admin'];
        require APP_PATH . '/middleware/require_role.php';

        $record  = null;
        $drivers = Bus::driversList();
        $routes  = Bus::routesList();
        $errors  = $_SESSION['_errors'] ?? [];
        unset($_SESSION['_errors']);
        require VIEW_PATH . '/admin/buses/form.php';
    }

    public function store(): void
    {
        $roles = ['admin'];
        require APP_PATH . '/middleware/require_role.php';
        CSRF::checkOrFail();

        $data   = $this->collect();
        $errors = $this->validate($data);

        if ($errors) {
            $_SESSION['_old']    = $data;
            $_SESSION['_errors'] = $errors;
            Response::redirect('admin/buses/create');
        }

        Bus::create($data);
        Flash::set('success', 'Bus created successfully.');
        Response::redirect('admin/buses');
    }

    public function edit(int $id): void
    {
        $roles = ['admin'];
        require APP_PATH . '/middleware/require_role.php';

        $record = Bus::find($id);
        if (!$record) Response::abort(404, 'Bus not found');

        $drivers = Bus::driversList();
        $routes  = Bus::routesList();
        $errors  = $_SESSION['_errors'] ?? [];
        unset($_SESSION['_errors']);
        require VIEW_PATH . '/admin/buses/form.php';
    }

    public function update(int $id): void
    {
        $roles = ['admin'];
        require APP_PATH . '/middleware/require_role.php';
        CSRF::checkOrFail();

        $record = Bus::find($id);
        if (!$record) Response::abort(404, 'Bus not found');

        $data   = $this->collect();
        $errors = $this->validate($data, $id);

        if ($errors) {
            $_SESSION['_old']    = $data;
            $_SESSION['_errors'] = $errors;
            Response::redirect("admin/buses/{$id}/edit");
        }

        Bus::update($id, $data);
        Flash::set('success', 'Bus updated.');
        Response::redirect('admin/buses');
    }

    public function destroy(int $id): void
    {
        $roles = ['admin'];
        require APP_PATH . '/middleware/require_role.php';
        CSRF::checkOrFail();

        if (!Bus::find($id)) Response::abort(404, 'Bus not found');

        if (Bus::isInUse($id)) {
            Flash::set('danger', 'Cannot delete: this bus has trips assigned.');
            Response::redirect('admin/buses');
        }

        Bus::delete($id);
        Flash::set('success', 'Bus deleted.');
        Response::redirect('admin/buses');
    }

    // ---------- helpers ----------
    private function collect(): array
    {
        $driverId = (int) ($_POST['driver_id'] ?? 0);
        $routeId  = (int) ($_POST['route_id']  ?? 0);

        return [
            'plate_number' => strtoupper(trim((string) ($_POST['plate_number'] ?? ''))),
            'model'        => trim((string) ($_POST['model'] ?? '')),
            'capacity'     => (int) ($_POST['capacity'] ?? 0),
            'driver_id'    => $driverId > 0 ? $driverId : null,
            'route_id'     => $routeId  > 0 ? $routeId  : null,
            'status'       => (string) ($_POST['status'] ?? 'active'),
        ];
    }

    private function validate(array $d, ?int $ignoreId = null): array
    {
        $v = new Validator($d);
        $v->required('plate_number', 'Plate number')->max('plate_number', 20)
          ->max('model', 80);

        $errors = $v->errors();
        if ($d['capacity'] < 1)             $errors['capacity'][] = 'Capacity must be at least 1.';
        if (Bus::plateExists($d['plate_number'], $ignoreId)) {
            $errors['plate_number'][] = 'That plate number is already registered.';
        }
        if (!in_array($d['status'], ['active','maintenance','inactive'], true)) {
            $errors['status'][] = 'Invalid status.';
        }
        return $errors;
    }
}