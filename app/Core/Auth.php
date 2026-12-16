<?php

class Auth
{
    private static ?array $user = null;

    public static function login(int $userId): void
    {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $userId;
        self::$user = null;
    }

    public static function logout(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }

        session_destroy();
        self::$user = null;
    }

    public static function user(): ?array
    {
        if (self::$user === null && isset($_SESSION['user_id'])) {
            $user = User::findById((int) $_SESSION['user_id']);
    
            if ($user !== null && (int) $user['is_blocked'] === 1) {
                self::logout();          // заблокированного выбрасывает при следующем запросе
                return null;
            }
    
            self::$user = $user;
        }
    
        return self::$user;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function isAdmin(): bool
    {
        $user = self::user();
    
        return $user !== null && $user['role'] === 'admin';
    }
}