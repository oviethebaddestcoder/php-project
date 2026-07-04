<?php

/**
 * Auth
 * Session-based authentication helpers shared by student and admin areas.
 */
class Auth
{
    public static function login(array $user): void
    {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
    }

    public static function check(): bool
    {
        return isset($_SESSION['user_id']);
    }

    public static function isAdmin(): bool
    {
        return self::check() && $_SESSION['role'] === 'admin';
    }

    public static function isStudent(): bool
    {
        return self::check() && $_SESSION['role'] === 'student';
    }

    public static function id(): ?int
    {
        return $_SESSION['user_id'] ?? null;
    }

    public static function user(): ?array
    {
        if (!self::check()) return null;
        return [
            'user_id'   => $_SESSION['user_id'],
            'full_name' => $_SESSION['full_name'],
            'email'     => $_SESSION['email'],
            'role'      => $_SESSION['role'],
        ];
    }

    /** Redirect to login if not authenticated as the given role ('student'|'admin'|null=any) */
    public static function require(?string $role = null): void
    {
        global $BASE_URL;
        if (!self::check()) {
            Flash::set('error', 'Please log in to continue.');
            header('Location: ' . $BASE_URL . '/login');
            exit;
        }
        if ($role !== null && $_SESSION['role'] !== $role) {
            Flash::set('error', 'You do not have access to that page.');
            header('Location: ' . $BASE_URL . '/');
            exit;
        }
    }

    public static function csrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function verifyCsrf(?string $token): bool
    {
        return isset($_SESSION['csrf_token']) && $token !== null
            && hash_equals($_SESSION['csrf_token'], $token);
    }
}

/**
 * Flash
 * One-request-lifetime flash messages for user feedback.
 */
class Flash
{
    public static function set(string $type, string $message): void
    {
        $_SESSION['flash'][$type] = $message;
    }

    public static function get(string $type): ?string
    {
        if (!empty($_SESSION['flash'][$type])) {
            $msg = $_SESSION['flash'][$type];
            unset($_SESSION['flash'][$type]);
            return $msg;
        }
        return null;
    }
}
