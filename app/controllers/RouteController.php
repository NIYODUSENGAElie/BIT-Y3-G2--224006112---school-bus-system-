<?php
declare(strict_types=1);

final class RouteController
{
    public function index(): void
    {
        $roles = ['admin'];
        require APP_PATH . '/middleware/require_role.php';

        $routes = Route::all();
        require VIEW_PATH . '/admin/routes/index.php';
    }

    public function create(): void
    {
        $roles = ['admin'];
        require APP_PATH . '/middleware/require_role.php';

        $record = null;
        $errors = $_SESSION['_errors'] ?? [];
        unset($_SESSION['_errors']);
        require VIEW_PATH . '/admin/routes/form.php';
    }

    public function store(): void
    {
        $roles = ['admin'];
        require APP_PATH . '/middleware/require_role.php';
        CSRF::checkOrFail();

        $data = $this->collect();
        $errors = $this->validate($data);

        if ($errors) {
            $_SESSION['_old']    = $data;
            $_SESSION['_errors'] = $errors;
            Response::redirect('admin/routes/create');
        }

        Route::create($data);
        Flash::set('success', 'Route created successfully.');
        Response::redirect('admin/routes');
    }

    public function edit(int $id): void
    {
        $roles = ['admin'];
        require APP_PATH . '/middleware/require_role.php';

        $record = Route::find($id);
        if (!$record) Response::abort(404, 'Route not found');

        $errors = $_SESSION['_errors'] ?? [];
        unset($_SESSION['_errors']);
        require VIEW_PATH . '/admin/routes/form.php';
    }

    public function update(int $id): void
    {
        $roles = ['admin'];
        require APP_PATH . '/middleware/require_role.php';
        CSRF::checkOrFail();

        $record = Route::find($id);
        if (!$record) Response::abort(404, 'Route not found');

        $data = $this->collect();
        $errors = $this->validate($data);

        if ($errors) {
            $_SESSION['_old']    = $data;
            $_SESSION['_errors'] = $errors;
            Response::redirect("admin/routes/{$id}/edit");
        }

        Route::update($id, $data);
        Flash::set('success', 'Route updated.');
        Response::redirect('admin/routes');
    }

    public function destroy(int $id): void
    {
        $roles = ['admin'];
        require APP_PATH . '/middleware/require_role.php';
        CSRF::checkOrFail();

        if (!Route::find($id)) Response::abort(404, 'Route not found');

        if (Route::isInUse($id)) {
            Flash::set('danger', 'Cannot delete: this route is assigned to one or more buses or trips.');
            Response::redirect('admin/routes');
        }

        Route::delete($id);
        Flash::set('success', 'Route deleted.');
        Response::redirect('admin/routes');
    }

    // ---------- helpers ----------
    private function collect(): array
    {
        return [
            'route_name'  => trim((string) ($_POST['route_name'] ?? '')),
            'origin'      => trim((string) ($_POST['origin'] ?? '')),
            'destination' => trim((string) ($_POST['destination'] ?? '')),
            'distance_km' => (float) ($_POST['distance_km'] ?? 0),
            'fare'        => (float) ($_POST['fare'] ?? 0),
            'is_active'   => isset($_POST['is_active']) ? 1 : 0,
        ];
    }

    private function validate(array $d): array
    {
        $v = new Validator($d);
        $v->required('route_name', 'Route name')->max('route_name', 120)
          ->required('origin', 'Origin')->max('origin', 120)
          ->required('destination', 'Destination')->max('destination', 120);

        $errors = $v->errors();
        if ($d['distance_km'] <= 0) $errors['distance_km'][] = 'Distance must be greater than 0.';
        if ($d['fare'] < 0)         $errors['fare'][]        = 'Fare cannot be negative.';
        return $errors;
    }
}