<?php
declare(strict_types=1);

namespace App\Core;

/** Login berbasis session. Peran: 'pemilik' atau 'karyawan'. */
final class Auth
{
    public static function attempt(string $username, string $password): bool
    {
        $user = Database::one('SELECT id, nama, role, password_hash FROM users WHERE username = ?', [$username]);

        if ($user === null || !password_verify($password, $user['password_hash'])) {
            return false;
        }

        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => (int) $user['id'], 'nama' => $user['nama'], 'role' => $user['role']];
        return true;
    }

    public static function check(): bool
    {
        return isset($_SESSION['user']);
    }

    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function id(): int
    {
        return (int) ($_SESSION['user']['id'] ?? 0);
    }

    public static function isOwner(): bool
    {
        return (self::user()['role'] ?? '') === 'pemilik';
    }

    public static function logout(): void
    {
        $_SESSION = [];
        session_destroy();
    }
}
