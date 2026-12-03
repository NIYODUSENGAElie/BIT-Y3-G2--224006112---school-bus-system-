<?php
declare(strict_types=1);

final class AuthController
{
    public function showRegister(): void
    {
        require VIEW_PATH . '/auth/register.php';
    }

    public function register(): void
    {
        CSRF::checkOrFail();

        $data = [
            'full_name'        => (string) ($_POST['full_name'] ?? ''),
            'email'            => strtolower(trim((string) ($_POST['email'] ?? ''))),
            'phone'            => (string) ($_POST['phone'] ?? ''),
            'password'         => (string) ($_POST['password'] ?? ''),
            'password_confirm' => (string) ($_POST['password_confirm'] ?? ''),
        ];

        $v = new Validator($data);
        $v->required('full_name', 'Full name')->max('full_name', 120)
          ->required('email', 'Email')->email('email')
          ->required('phone', 'Phone')->regex('phone', '/^[0-9+\s\-]{7,20}$/', 'Phone must be 7–20 digits/symbols')
          ->required('password', 'Password')->min('password', 8, 'Password')
          ->matches('password', 'password_confirm', 'Password confirmation');

        if ($v->fails()) {
            $oldInput = $data;
            unset($oldInput['password'], $oldInput['password_confirm']);
            $_SESSION['_old'] = $oldInput;
            $_SESSION['_errors'] = $v->errors();
            Response::redirect('register');
        }

        if (User::emailExists($data['email'])) {
            $oldInput = $data;
            unset($oldInput['password'], $oldInput['password_confirm']);
            $_SESSION['_old'] = $oldInput;
            $_SESSION['_errors'] = ['email' => ['That email is already registered.']];
            Response::redirect('register');
        }

        try {
            User::create([
                'full_name'     => $data['full_name'],
                'email'         => $data['email'],
                'phone'         => $data['phone'],
                'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
                'role'          => 'student',
            ]);
        } catch (Throwable $e) {
            error_log('[REGISTER] ' . $e->getMessage());
            $_SESSION['_errors'] = ['general' => ['Registration failed. Try again.']];
            Response::redirect('register');
        }

        Flash::set('success', 'Account created. Please log in.');
        Response::redirect('login');
    }

    public function showLogin(): void
    {
        require VIEW_PATH . '/auth/login.php';
    }

    public function login(): void
    {
        CSRF::checkOrFail();

        $email    = strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');

        $v = new Validator(['email' => $email, 'password' => $password]);
        $v->required('email', 'Email')->email('email')
          ->required('password', 'Password');

        if ($v->fails()) {
            $_SESSION['_old']    = ['email' => $email];
            $_SESSION['_errors'] = $v->errors();
            Response::redirect('login');
        }

        $user = User::findByEmail($email);
        $hash = $user['password_hash'] ?? password_hash('invalid-password-placeholder', PASSWORD_DEFAULT);
        $ok   = password_verify($password, $hash);

        if (!$user || !$ok) {
            $_SESSION['_old']    = ['email' => $email];
            $_SESSION['_errors'] = ['general' => ['Invalid email or password.']];
            Response::redirect('login');
        }

        if ((int) $user['is_active'] !== 1) {
            $_SESSION['_errors'] = ['general' => ['Your account is deactivated. Contact the admin.']];
            Response::redirect('login');
        }

        Auth::login($user);

        // ✅ Role-based landing
        Response::redirect(Auth::homeFor($user['role']));
    }

    public function logout(): void
    {
        CSRF::checkOrFail();
        Auth::logout();
        Flash::set('success', 'You have been logged out.');
        Response::redirect('login');
    }
}