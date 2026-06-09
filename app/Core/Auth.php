<?php

namespace App\Core;

use App\Models\User;

class Auth
{
    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function check(): bool
    {
        return !empty($_SESSION['user']);
    }

    public static function attempt(string $username, string $password): bool
    {
        $user = (new User())->findByUsername($username);

        if (!$user || !$user['active'] || !password_verify($password, $user['password'])) {
            return false;
        }

        unset($user['password']);
        $_SESSION['user'] = $user;
        return true;
    }

    public static function logout(): void
    {
        unset($_SESSION['user']);
        session_regenerate_id(true);
    }

    public static function requireLogin(): array
    {
        if (!self::check()) {
            header('Location: ' . url('/login'));
            exit;
        }

        return self::user();
    }

    public static function requireRole(array $roles): array
    {
        $user = self::requireLogin();

        if (!in_array($user['role'], $roles, true)) {
            flash('error', 'Acces non autorise pour votre profil.');
            header('Location: ' . url('/dashboard'));
            exit;
        }

        return $user;
    }

    public static function dashboardPath(string $role): string
    {
        return match ($role) {
            'responsable' => '/dashboard',
            'livreur' => '/livreur/livraisons',
            'client' => '/client/livraisons',
            default => '/login',
        };
    }
}
