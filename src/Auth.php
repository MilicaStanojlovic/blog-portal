<?php
/**
 * Auth — upravljanje sesijom, prijavom i odjavom korisnika.
 */
class Auth
{
    // Pokretanje sesije (poziva se jednom na početku svakog zahteva)
    public static function startSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function login(array $user): void
    {
        // Regeneracija ID-a sesije sprečava session fixation napad
        session_regenerate_id(true);
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];
    }

    public static function logout(): void
    {
        $_SESSION = [];
        session_destroy();
    }

    public static function isLoggedIn(): bool
    {
        return isset($_SESSION['user_id']);
    }

    public static function isAdmin(): bool
    {
        return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
    }

    // Zaštita admin stranica — poziva se na vrhu svake admin stranice
    public static function requireAdmin(): void
    {
        if (!self::isAdmin()) {
            http_response_code(403);
            die('Pristup zabranjen.');
        }
    }

    public static function currentUserId(): ?int
    {
        return $_SESSION['user_id'] ?? null;
    }

    // --- CSRF zaštita ---

    public static function generateCsrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    // Validacija tokena — poziva se pri obradi svake POST forme
    public static function validateCsrfToken(string $token): bool
    {
        return isset($_SESSION['csrf_token'])
            && hash_equals($_SESSION['csrf_token'], $token);
    }
}
