<?php
declare(strict_types=1);

final class UserController
{
    private const ROLES = ['student', 'driver', 'admin'];

    public function index(): void
    {
        $roles = ['admin'];
        require APP_PATH . '/middleware/require_role.php';

        $users = User::all();
        require VIEW_PATH . '/admin/users/index.php';
    }

    public function create(): void
    {
        $roles = ['admin'];
        require APP_PATH . '/middleware/require_role.php';

        $record = null;
        $errors = $_SESSION['_errors'] ?? [];
        unset($_SESSION['_errors']);
        require VIEW_PATH . '/admin/users/form.php';
    }

    public function store(): void
    {
        $roles = ['admin'];
        require APP_PATH . '/middleware/require_role.php';
        CSRF::checkOrFail();

        $data   = $this->collect();
        $errors = $this->validate($data, null, true);

        if ($errors) {
            $_SESSION['_old']    = $data;
            $_SESSION['_errors'] = $errors;
            Response::redirect('admin/users/create');
        }

        $data['password_hash'] = password_hash($data['password'], PASSWORD_DEFAULT);
        User::create($data);

        Flash::set('success', 'User created successfully.');
        Response::redirect('admin/users');
    }

    public function edit(int $id): void
    {
        $roles = ['admin'];
        require APP_PATH . '/middleware/require_role.php';

        $record = User::findById($id);
        if (!$record) Response::abort(404, 'User not found');

        $errors = $_SESSION['_errors'] ?? [];
        unset($_SESSION['_errors']);
        require VIEW_PATH . '/admin/users/form.php';
    }

    public function update(int $id): void
    {
        $roles = ['admin'];
        require APP_PATH . '/middleware/require_role.php';
        CSRF::checkOrFail();

        $record = User::findById($id);
        if (!$record) Response::abort(404, 'User not found');

        $data   = $this->collect();
        $errors = $this->validate($data, $id, false);

        if ($errors) {
            $_SESSION['_old']    = $data;
            $_SESSION['_errors'] = $errors;
            Response::redirect("admin/users/{$id}/edit");
        }

        // Prevent demoting the last admin
        if ($record['role'] === 'admin' && $data['role'] !== 'admin'
            && User::countByRole('admin') <= 1) {
            $_SESSION['_errors'] = ['role' => ['Cannot change the only admin account.']];
            Response::redirect("admin/users/{$id}/edit");
        }

        User::update($id, $data);

        // Optional password change
        if (!empty($data['password'])) {
            User::updatePassword($id, $data['password']);
        }

        Flash::set('success', 'User updated.');
        Response::redirect('admin/users');
    }

    public function toggle(int $id): void
    {
        $roles = ['admin'];
        require APP_PATH . '/middleware/require_role.php';
        CSRF::checkOrFail();

        $record = User::findById($id);
        if (!$record) Response::abort(404, 'User not found');

        if ((int) $record['id'] === Auth::id()) {
            Flash::set('danger', 'You cannot deactivate your own account.');
            Response::redirect('admin/users');
        }

        User::toggleActive($id);
        Flash::set('success', 'User status changed.');
        Response::redirect('admin/users');
    }

    public function destroy(int $id): void
    {
        $roles = ['admin'];
        require APP_PATH . '/middleware/require_role.php';
        CSRF::checkOrFail();

        $record = User::findById($id);
        if (!$record) Response::abort(404, 'User not found');

        if ($id === Auth::id()) {
            Flash::set('danger', 'You cannot delete your own account.');
            Response::redirect('admin/users');
        }

        if (User::isInUse($id)) {
            Flash::set('danger', 'Cannot delete: user has bookings or is assigned as a driver.');
            Response::redirect('admin/users');
        }

        User::delete($id);
        Flash::set('success', 'User deleted.');
        Response::redirect('admin/users');
    }

    // ---------- helpers ----------
    private function collect(): array
    {
        return [
            'full_name' => trim((string) ($_POST['full_name'] ?? '')),
            'email'     => strtolower(trim((string) ($_POST['email'] ?? ''))),
            'phone'     => trim((string) ($_POST['phone'] ?? '')),
            'role'      => (string) ($_POST['role'] ?? 'student'),
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
            'password'         => (string) ($_POST['password'] ?? ''),
            'password_confirm' => (string) ($_POST['password_confirm'] ?? ''),
        ];
    }

    private function validate(array $d, ?int $ignoreId, bool $isCreate): array
    {
        $v = new Validator($d);
        $v->required('full_name', 'Full name')->max('full_name', 120)
          ->required('email', 'Email')->email('email')
          ->required('phone', 'Phone')->regex('phone', '/^[0-9+\s\-]{7,20}$/', 'Phone must be 7–20 digits');

        $errors = $v->errors();
        if (User::emailExists($d['email'], $ignoreId)) {
            $errors['email'][] = 'That email is already registered.';
        }
        if (!in_array($d['role'], self::ROLES, true)) {
            $errors['role'][] = 'Invalid role.';
        }
        if ($isCreate || $d['password'] !== '' || $d['password_confirm'] !== '') {
            $v2 = new Validator($d);
            $v2->required('password', 'Password')->min('password', 8, 'Password')
               ->matches('password', 'password_confirm', 'Password confirmation');
            $errors = array_merge_recursive($errors, $v2->errors());
        }
        return $errors;
    }
}