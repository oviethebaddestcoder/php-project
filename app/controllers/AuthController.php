<?php

class AuthController
{
    public function showLogin(): void
    {
        if (Auth::check()) {
            $this->redirectHome();
            return;
        }
        $csrf = Auth::csrfToken();
        require __DIR__ . '/../views/auth/login.php';
    }

    public function login(): void
    {
        global $BASE_URL;

        if (!Auth::verifyCsrf($_POST['csrf_token'] ?? null)) {
            Flash::set('error', 'Invalid session token, please try again.');
            header('Location: ' . $BASE_URL . '/login');
            exit;
        }

        $v = new Validator($_POST);
        $v->required('email', 'Email')->email('email')->required('password', 'Password');

        if ($v->fails()) {
            Flash::set('error', $v->firstError());
            header('Location: ' . $BASE_URL . '/login');
            exit;
        }

        $email = trim($_POST['email']);
        $password = $_POST['password'];

        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            Flash::set('error', 'Incorrect email or password.');
            header('Location: ' . $BASE_URL . '/login');
            exit;
        }

        Auth::login($user);
        ActivityLog::record($user['user_id'], 'Logged in');

        header('Location: ' . $BASE_URL . ($user['role'] === 'admin' ? '/admin/dashboard' : '/student/dashboard'));
        exit;
    }

    public function showRegister(): void
    {
        if (Auth::check()) {
            $this->redirectHome();
            return;
        }
        $csrf = Auth::csrfToken();
        require __DIR__ . '/../views/auth/register.php';
    }

    public function register(): void
    {
        global $BASE_URL;

        if (!Auth::verifyCsrf($_POST['csrf_token'] ?? null)) {
            Flash::set('error', 'Invalid session token, please try again.');
            header('Location: ' . $BASE_URL . '/register');
            exit;
        }

        $v = new Validator($_POST);
        $v->required('full_name', 'Full name')
          ->required('email', 'Email')->email('email')
          ->required('matric_no', 'Matric number')
          ->required('password', 'Password')->minLength('password', 6, 'Password')
          ->matches('confirm_password', 'password', 'Password confirmation');

        $userModel = new User();
        $studentModel = new Student();

        $email = trim($_POST['email'] ?? '');
        $matric = trim($_POST['matric_no'] ?? '');

        if (!$v->fails() && $userModel->emailExists($email)) {
            $v->fails(); // no-op, just for readability
            Flash::set('error', 'That email is already registered.');
            header('Location: ' . $BASE_URL . '/register');
            exit;
        }

        if (!$v->fails() && $studentModel->matricExists($matric)) {
            Flash::set('error', 'That matric number is already registered.');
            header('Location: ' . $BASE_URL . '/register');
            exit;
        }

        if ($v->fails()) {
            Flash::set('error', $v->firstError());
            header('Location: ' . $BASE_URL . '/register');
            exit;
        }

        $fullName = $v->clean('full_name');
        $department = $v->clean('department');
        $level = $v->clean('level');
        $hash = password_hash($_POST['password'], PASSWORD_BCRYPT);

        $db = Database::connect();
        $db->beginTransaction();
        try {
            $userId = $userModel->create($fullName, $email, $hash, 'student');
            $studentModel->create($userId, $matric, $department ?: null, $level ?: null);
            $db->commit();
        } catch (Exception $e) {
            $db->rollBack();
            Flash::set('error', 'Registration failed. Please try again.');
            header('Location: ' . $BASE_URL . '/register');
            exit;
        }

        ActivityLog::record($userId, 'Registered a new student account');
        Flash::set('success', 'Account created. You can now log in.');
        header('Location: ' . $BASE_URL . '/login');
        exit;
    }

    public function logout(): void
    {
        global $BASE_URL;
        if (Auth::check()) {
            ActivityLog::record(Auth::id(), 'Logged out');
        }
        Auth::logout();
        header('Location: ' . $BASE_URL . '/login');
        exit;
    }

    private function redirectHome(): void
    {
        global $BASE_URL;
        $role = $_SESSION['role'] ?? 'student';
        header('Location: ' . $BASE_URL . ($role === 'admin' ? '/admin/dashboard' : '/student/dashboard'));
        exit;
    }
}
