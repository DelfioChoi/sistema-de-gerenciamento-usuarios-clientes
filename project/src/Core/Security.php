<?php

namespace App\Core;

class Security
{
    public static function setSecurityHeaders(): void
    {
        header('X-Frame-Options: SAMEORIGIN');
        header('X-Content-Type-Options: nosniff');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
    }

    public static function enforceSessionTimeout(int $timeoutSeconds = 1800): void
    {
        $lastActivity = $_SESSION['last_activity'] ?? null;

        if ($lastActivity !== null && (time() - (int) $lastActivity) > $timeoutSeconds) {
            session_unset();
            session_destroy();
            session_start();
            $_SESSION['flash'] = [
                'type' => 'error',
                'message' => 'Sua sessao expirou. Faca login novamente.',
            ];
        }

        $_SESSION['last_activity'] = time();
    }

    public static function csrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    public static function validateCsrfToken(?string $token): bool
    {
        return is_string($token)
            && !empty($_SESSION['csrf_token'])
            && hash_equals($_SESSION['csrf_token'], $token);
    }

    public static function verifyCsrfOrAbort(?string $token, string $redirect = '/login'): void
    {
        if (!self::validateCsrfToken($token)) {
            $_SESSION['flash'] = [
                'type' => 'error',
                'message' => 'Sessao invalida. Tente novamente.',
            ];
            header('Location: ' . $redirect);
            exit;
        }
    }

    public static function getValidInt($value): ?int
    {
        $validated = filter_var($value, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);

        return $validated === false ? null : (int) $validated;
    }
}
