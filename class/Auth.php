
<?php

class Auth
{
    // Memeriksa apakah pengguna sudah login
    public static function check(): bool
    {
        return isset($_SESSION['user']);
    }

    // Mengambil data pengguna
    public static function user()
    {
        return $_SESSION['user'] ?? null;
    }

    // Memastikan pengguna sudah login
    public static function requireLogin(): void
    {
        if (!self::check()) {
            header('Location: /lab10_php_oop/index.php/auth/login');
            exit;
        }
    }

    // Memeriksa hak akses berdasarkan role
    public static function requireRole($role): void
    {
        self::requireLogin();

        $userRole = strtolower(trim((string) ($_SESSION['user']['role'] ?? '')));
        $requiredRole = strtolower(trim((string) $role));

        if ($userRole !== $requiredRole) {
            http_response_code(403);
            exit('Akses Ditolak');
        }
    }
}

?>
