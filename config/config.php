<?php

define('APP_NAME', 'LivraTrack Gabon');
define('APP_ENV', 'local');
define('APP_PATH', __DIR__ . '/../app');

// ── Configuration Email ──
// En production : remplace par ton serveur SMTP réel
// En local (XAMPP) : les emails sont journalisés dans storage/mail.log
define('MAIL_FROM',    'noreply@livratrack.ga');
define('MAIL_FROM_NAME', APP_NAME);
define('MAIL_LOG',     __DIR__ . '/../storage/mail.log');

function url(string $path = ''): string
{
    $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
    $path = '/' . ltrim($path, '/');

    return ($base === '/' ? '' : $base) . $path;
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function status_label(string $status): string
{
    $labels = [
        'enregistree' => 'Enregistree',
        'prise_en_charge' => 'Prise en charge',
        'en_transit' => 'En transit',
        'arrivee_zone' => 'Arrivee en zone',
        'livree' => 'Livree',
        'annulee' => 'Annulee',
    ];

    return $labels[$status] ?? ucfirst(str_replace('_', ' ', $status));
}

function is_late(array $livraison): bool
{
    if (empty($livraison['date_livraison']) || in_array($livraison['statut'], ['livree', 'annulee'], true)) {
        return false;
    }

    return strtotime($livraison['date_livraison']) < strtotime(date('Y-m-d'));
}

function progress_percent(string $status): int
{
    $values = [
        'enregistree' => 12,
        'prise_en_charge' => 32,
        'en_transit' => 58,
        'arrivee_zone' => 78,
        'livree' => 100,
        'annulee' => 0,
    ];

    return $values[$status] ?? 0;
}

function flash(?string $key = null, ?string $message = null): ?string
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if ($key !== null && $message !== null) {
        $_SESSION['flash'][$key] = $message;
        return null;
    }

    if ($key !== null) {
        $value = $_SESSION['flash'][$key] ?? null;
        unset($_SESSION['flash'][$key]);
        return $value;
    }

    return null;
}
