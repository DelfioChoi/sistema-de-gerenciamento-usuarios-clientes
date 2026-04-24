<?php

namespace App\Core;

use App\Model\User;

class Auth
{
    private const MAX_ATTEMPTS = 5;
    private const BLOCK_SECONDS = 900;

    public static function attemptLogin(string $email, string $password): array
    {
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $bucket = self::getRateLimitBucket($email, $ip);

        if (($bucket['blocked_until'] ?? 0) > time()) {
            $remaining = (int) ceil(($bucket['blocked_until'] - time()) / 60);

            return [
                'success' => false,
                'message' => 'Muitas tentativas de login. Tente novamente em ' . max(1, $remaining) . ' minuto(s).',
            ];
        }

        $user = User::findByEmail($email);

        if (!$user || $user['status'] !== 'A' || !password_verify($password, $user['password'])) {
            self::recordFailedAttempt($email, $ip, $bucket);

            return [
                'success' => false,
                'message' => 'Login invalido. Verifique seu e-mail, senha ou status do usuario.',
            ];
        }

        self::clearFailedAttempts($email, $ip);
        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'role' => self::getUserRole($user['id']),
        ];

        return ['success' => true];
    }

    public static function check()
    {
        return $_SESSION['user'] ?? null;
    }

    public static function logout()
    {
        session_unset();
        session_destroy();
    }

    private static function getUserRole($userId)
    {
        $pdo = \Database::connect();

        $stmt = $pdo->prepare("
            SELECT b.type
            FROM users_access_profile a
            JOIN access_profile b ON b.id = a.id_access_profile_fk
            WHERE a.id_user_fk = :id
            LIMIT 1
        ");

        $stmt->bindValue(':id', $userId);
        $stmt->execute();

        $result = $stmt->fetch();

        return $result ? ucfirst(strtolower($result['type'])) : null;
    }

    private static function getRateLimitBucket(string $email, string $ip): array
    {
        $data = self::loadRateLimitStore();
        $key = self::buildRateLimitKey($email, $ip);

        return $data[$key] ?? [
            'attempts' => 0,
            'blocked_until' => 0,
            'last_attempt' => 0,
        ];
    }

    private static function recordFailedAttempt(string $email, string $ip, array $bucket): void
    {
        $data = self::loadRateLimitStore();
        $key = self::buildRateLimitKey($email, $ip);

        $attempts = (int) ($bucket['attempts'] ?? 0) + 1;
        $blockedUntil = $attempts >= self::MAX_ATTEMPTS ? time() + self::BLOCK_SECONDS : 0;

        $data[$key] = [
            'attempts' => $blockedUntil > 0 ? 0 : $attempts,
            'blocked_until' => $blockedUntil,
            'last_attempt' => time(),
        ];

        self::saveRateLimitStore($data);
    }

    private static function clearFailedAttempts(string $email, string $ip): void
    {
        $data = self::loadRateLimitStore();
        $key = self::buildRateLimitKey($email, $ip);
        unset($data[$key]);
        self::saveRateLimitStore($data);
    }

    private static function buildRateLimitKey(string $email, string $ip): string
    {
        return sha1(strtolower(trim($email)) . '|' . $ip);
    }

    private static function loadRateLimitStore(): array
    {
        $path = self::getRateLimitStorePath();

        if (!file_exists($path)) {
            return [];
        }

        $decoded = json_decode((string) file_get_contents($path), true);

        return is_array($decoded) ? $decoded : [];
    }

    private static function saveRateLimitStore(array $data): void
    {
        file_put_contents(self::getRateLimitStorePath(), json_encode($data, JSON_PRETTY_PRINT));
    }

    private static function getRateLimitStorePath(): string
    {
        $dir = dirname(__DIR__, 2) . '/storage';

        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        return $dir . '/login_rate_limit.json';
    }
}
