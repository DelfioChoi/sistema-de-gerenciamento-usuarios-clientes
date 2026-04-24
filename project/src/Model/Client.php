<?php

namespace App\Model;

use PDO;

class Client
{
    public static function allWithPagination(int $page = 1, int $perPage = 20, array $filters = [], string $sort = 'id', string $direction = 'asc'): array
    {
        $pdo = \Database::connect();
        $offset = ($page - 1) * $perPage;
        [$whereSql, $params] = self::buildFilters($filters);

        $sortMap = [
            'id' => 'id',
            'fantasy_name' => 'fantasy_name',
            'email' => 'email',
            'cpf_cnpj' => 'cpf_cnpj',
            'phone' => 'phone',
            'status' => 'status',
        ];

        $orderBy = $sortMap[$sort] ?? $sortMap['id'];
        $direction = strtolower($direction) === 'desc' ? 'DESC' : 'ASC';

        $stmt = $pdo->prepare("
            SELECT *
            FROM clients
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

        $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM clients {$whereSql}");

        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }

        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return (int) ($result['total'] ?? 0);
    }

    public static function countActive(): int
    {
        return self::count(['status' => 'A']);
    }

    public static function latest(int $limit = 5): array
    {
        $pdo = \Database::connect();

        $stmt = $pdo->prepare("
            SELECT *
            FROM clients
            ORDER BY id DESC
            LIMIT :limit
        ");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find(int $id)
    {
        $pdo = \Database::connect();

        $stmt = $pdo->prepare("SELECT * FROM clients WHERE id = :id LIMIT 1");
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function findByEmail($email)
    {
        $pdo = \Database::connect();

        $stmt = $pdo->prepare("SELECT * FROM clients WHERE email = :email LIMIT 1");
        $stmt->bindValue(':email', $email);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function findByCpfCnpj($cpf_cnpj)
    {
        $pdo = \Database::connect();

        $stmt = $pdo->prepare("SELECT * FROM clients WHERE cpf_cnpj = :cpf_cnpj LIMIT 1");
        $stmt->bindValue(':cpf_cnpj', $cpf_cnpj);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function create($data)
    {
        $pdo = \Database::connect();

        $stmt = $pdo->prepare("INSERT INTO clients (fantasy_name, email, cpf_cnpj, phone, status) VALUES (:fantasy_name, :email, :cpf_cnpj, :phone, :status)");
        $stmt->bindValue(':fantasy_name', $data['fantasy_name']);
        $stmt->bindValue(':email', $data['email']);
        $stmt->bindValue(':cpf_cnpj', $data['cpf_cnpj']);
        $stmt->bindValue(':phone', $data['phone']);
        $stmt->bindValue(':status', 'A');
        $stmt->execute();
    }

    public static function update($data)
    {
        $pdo = \Database::connect();

        $stmt = $pdo->prepare("UPDATE clients SET fantasy_name = :fantasy_name, email = :email, cpf_cnpj = :cpf_cnpj, phone = :phone, status = :status WHERE id = :id");
        $stmt->bindValue(':fantasy_name', $data['fantasy_name']);
        $stmt->bindValue(':email', $data['email']);
        $stmt->bindValue(':cpf_cnpj', $data['cpf_cnpj']);
        $stmt->bindValue(':phone', $data['phone']);
        $stmt->bindValue(':status', $data['status']);
        $stmt->bindValue(':id', $data['id'], PDO::PARAM_INT);
        $stmt->execute();
    }

    public static function delete(int $id)
    {
        $pdo = \Database::connect();

        $stmt = $pdo->prepare("UPDATE clients SET status = 'I' WHERE id = :id");
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
    }

    private static function buildFilters(array $filters): array
    {
        $clauses = [];
        $params = [];

        if (!empty($filters['search'])) {
            $clauses[] = '(fantasy_name ILIKE :search OR email ILIKE :search)';
            $params[':search'] = '%' . $filters['search'] . '%';
        }

        if (!empty($filters['status']) && in_array($filters['status'], ['A', 'I'], true)) {
            $clauses[] = 'status = :status';
            $params[':status'] = $filters['status'];
        }

        $whereSql = empty($clauses) ? '' : 'WHERE ' . implode(' AND ', $clauses);

        return [$whereSql, $params];
    }
}
