<?php

namespace App\Service;

use App\Model\User;

class UserService
{
    private static function resolveRoleValue(array $data): ?string
    {
        $role = $data['role'] ?? $data['access_level'] ?? null;

        if ($role === null) {
            return null;
        }

        return strtolower(trim($role));
    }

    public static function validate($data)
    {
        $errors = [];
        $isCreate = ($data['id'] ?? null) === null;

        if (empty($data['name'])) {
            $errors[] = 'Nome e obrigatorio';
        }

        if (empty($data['email'])) {
            $errors[] = 'Email e obrigatorio';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Email invalido';
        }

        if (empty($data['birth_date'])) {
            $errors[] = 'Data de nascimento e obrigatoria';
        }

        if (empty(self::resolveRoleValue($data))) {
            $errors[] = 'Nivel de acesso e obrigatorio';
        }

        if (!empty($data['status']) && !in_array($data['status'], ['A', 'I'], true)) {
            $errors[] = 'Status invalido';
        }

        if ($isCreate) {
            if (empty($data['password'])) {
                $errors[] = 'Senha e obrigatoria';
            } elseif (strlen($data['password']) < 6) {
                $errors[] = 'Senha deve ter pelo menos 6 caracteres';
            }

            if (empty($data['confirm_password'])) {
                $errors[] = 'Confirmacao de senha e obrigatoria';
            } elseif ($data['password'] !== ($data['confirm_password'] ?? '')) {
                $errors[] = 'Senhas nao coincidem';
            }
        } elseif (!empty($data['password']) && strlen($data['password']) < 6) {
            $errors[] = 'Senha deve ter pelo menos 6 caracteres';
        }

        if (!empty($data['email'])) {
            $existing = User::findByEmail($data['email']);
            if ($existing && (($data['id'] ?? null) === null || (int) $existing['id'] !== (int) ($data['id'] ?? 0))) {
                $errors[] = 'Email ja cadastrado';
            }
        }

        return $errors;
    }
}
