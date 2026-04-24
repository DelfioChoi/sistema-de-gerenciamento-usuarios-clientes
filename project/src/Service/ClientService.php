<?php

namespace App\Service;

use App\Model\Client;

class ClientService {

    public static function validate($data) {
        $errors = [];

        if (empty($data['fantasy_name'])) {
            $errors[] = 'Nome é obrigatório';
        }

        if (empty($data['email'])) {
            $errors[] = 'Email é obrigatório';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Email inválido';
        }

        if (empty($data['cpf_cnpj'])) {
            $errors[] = 'CPF/CNPJ é obrigatório';
        } elseif (!self::validateCpfCnpj($data['cpf_cnpj'])) {
            $errors[] = 'CPF/CNPJ inválido';
        }

        if (empty($data['phone'])) {
            $errors[] = 'Telefone é obrigatório';
        }

        if (!empty($data['email'])) {
            $existing = Client::findByEmail($data['email']);
            if ($existing && (!isset($data['id']) || $existing['id'] != $data['id'])) {
                $errors[] = 'Email já cadastrado';
            }
        }

        if (!empty($data['cpf_cnpj'])) {
            $existing = Client::findByCpfCnpj($data['cpf_cnpj']);
            if ($existing && (!isset($data['id']) || $existing['id'] != $data['id'])) {
                $errors[] = 'CPF/CNPJ já cadastrado';
            }
        }

        return $errors;
    }

    private static function validateCpfCnpj($value) {
        $value = preg_replace('/[^0-9]/', '', $value);

        if (strlen($value) === 11) {
            return self::validateCpf($value);
        }

        if (strlen($value) === 14) {
            return self::validateCnpj($value);
        }

        return false;
    }

    private static function validateCpf($cpf) {
        if (preg_match('/(\d)\1{10}/', $cpf)) {
            return false;
        }

        return true;
    }

    private static function validateCnpj($cnpj) {
        if (preg_match('/(\d)\1{13}/', $cnpj)) {
            return false;
        }

        return true;
    }
}
