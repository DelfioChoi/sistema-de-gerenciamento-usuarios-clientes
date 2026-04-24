<?php

namespace App\Model;

use PDO;

class User
{
    private static function resolveRoleValue(array $data): ?string
    {
        $role = $data['role'] ?? $data['access_level'] ?? null;

        if ($role === null) {
            return null;
        }

        return strtolower(trim($role));
    }

    public static function findByEmail($email)
    {
        $pdo = \Database::connect();

        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->bindValue(':email', $email);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function allWithPagination(int $page = 1, int $perPage = 20, array $filters = [], string $sort = 'id', string $direction = 'asc'): array
    {
        $pdo = \Database::connect();
        $offset = ($page - 1) * $perPage;
        [$whereSql, $params] = self::buildFilters($filters);

        $sortMap = [
            'id' => 'a.id',
            'name' => 'a.name',
            'email' => 'a.email',
            'birth_date' => 'a.birth_date',
            'status' => 'a.status',
            'role' => 'c.type',
        ];

        $orderBy = $sortMap[$sort] ?? $sortMap['id'];
        $direction = strtolower($direction) === 'desc' ? 'DESC' : 'ASC';

        $stmt = $pdo->prepare("
            SELECT
                a.id,
                a.name,
                a.birth_date,
                a.email,
                a.status,
                INITCAP(c.type) AS role
            FROM users a
            JOIN users_access_profile b ON b.id_user_fk = a.id
            JOIN access_profile c ON c.id = b.id_access_profile_fk
            {$whereSql}
            ORDER BY {$orderBy} {$direction}
            LIMIT :limit OFFSET :offset
        ");

        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }

        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function count(array $filters = []): int
    {
        $pdo = \Database::connect();
        [$whereSql, $params] = self::buildFilters($filters);

        $stmt = $pdo->prepare("
            SELECT COUNT(*) as total
            FROM users a
            JOIN users_access_profile b ON b.id_user_fk = a.id
            JOIN access_profile c ON c.id = b.id_access_profile_fk
            {$whereSql}
        ");

        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }

        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return (int) ($result['total'] ?? 0);
    }

    public static function findWithRole($id)
    {
        $pdo = \Database::connect();

        $stmt = $pdo->prepare("
            SELECT
                a.*,
                LOWER(c.type) AS role
            FROM users a
            LEFT JOIN users_access_profile b ON b.id_user_fk = a.id
            LEFT JOIN access_profile c ON c.id = b.id_access_profile_fk
            WHERE a.id = :id
            LIMIT 1
        ");
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function create($data)
    {
        $pdo = \Database::connect();

        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare("INSERT INTO users (name, birth_date, email, password, status) VALUES (:name, :birth_date, :email, :password, :status)");
            $stmt->execute([
                ':name' => $data['name'],
                ':birth_date' => $data['birth_date'],
                ':email' => $data['email'],
                ':password' => password_hash($data['password'], PASSWORD_DEFAULT),
                ':status' => 'A',
            ]);

            $userId = $pdo->lastInsertId();
            $map = ['admin' => 1, 'editor' => 2];
            $role = self::resolveRoleValue($data);

            if (($map[$role] ?? null) === null) {
                throw new \Exception('Perfil invalido');
            }

            $stmt = $pdo->prepare("INSERT INTO users_access_profile (id_user_fk, id_access_profile_fk) VALUES (:user_id, :profile_id)");
            $stmt->execute([
                ':user_id' => $userId,
                ':profile_id' => $map[$role],
            ]);

            $pdo->commit();
        } catch (\Exception $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function update($data)
    {
        $pdo = \Database::connect();

        try {
            $pdo->beginTransaction();

            $fields = [
                'name = :name',
                'birth_date = :birth_date',
                'email = :email',
                'status = :status',
            ];

            $params = [
                ':name' => $data['name'],
                ':birth_date' => $data['birth_date'],
                ':email' => $data['email'],
                ':status' => $data['status'],
                ':id' => $data['id'],
            ];

            if (!empty($data['password'])) {
                $fields[] = 'password = :password';
                $params[':password'] = password_hash($data['password'], PASSWORD_DEFAULT);
            }

            $stmt = $pdo->prepare("UPDATE users SET " . implode(', ', $fields) . " WHERE id = :id");
            $stmt->execute($params);

            $map = ['admin' => 1, 'editor' => 2];
            $role = self::resolveRoleValue($data);

            if (($map[$role] ?? null) === null) {
                throw new \Exception('Perfil invalido');
            }

            $stmt = $pdo->prepare("
                UPDATE users_access_profile
                SET id_access_profile_fk = :profile_id
                WHERE id_user_fk = :user_id
            ");
            $stmt->execute([
                ':profile_id' => $map[$role],
                ':user_id' => $data['id'],
            ]);

            $pdo->commit();
        } catch (\Exception $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function delete(int $id)
    {
        $pdo = \Database::connect();

        $stmt = $pdo->prepare("UPDATE users SET status = 'I' WHERE id = :id");
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
    }

    private static function buildFilters(array $filters): array
    {
        $clauses = [];
        $params = [];

        if (!empty($filters['search'])) {
            $clauses[] = '(a.name ILIKE :search OR a.email ILIKE :search)';
            $params[':search'] = '%' . $filters['search'] . '%';
        }

        if (!empty($filters['status']) && in_array($filters['status'], ['A', 'I'], true)) {
            $clauses[] = 'a.status = :status';
            $params[':status'] = $filters['status'];
        }

        if (!empty($filters['role']) && in_array($filters['role'], ['admin', 'editor'], true)) {
            $clauses[] = 'LOWER(c.type) = :role';
            $params[':role'] = $filters['role'];
        }

        $whereSql = empty($clauses) ? '' : 'WHERE ' . implode(' AND ', $clauses);

        return [$whereSql, $params];
    }
}
