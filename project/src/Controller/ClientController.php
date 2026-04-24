<?php

namespace App\Controller;

use App\Core\Middleware;
use App\Core\Security;
use App\Model\Client;
use App\Service\ClientService;

class ClientController
{

    public function index()
    {
        Middleware::auth();

        $filters = [
            'search' => trim($_GET['search'] ?? ''),
            'status' => $_GET['status'] ?? '',
        ];

        $sort = $_GET['sort'] ?? 'id';
        $direction = $_GET['direction'] ?? 'asc';
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 20;
        $totalClients = Client::count($filters);
        $totalPages = max(1, (int) ceil($totalClients / $perPage));
        $page = min($page, $totalPages);

        $clients = Client::allWithPagination($page, $perPage, $filters, $sort, $direction);

        require __DIR__ . '/../../views/clients/index.php';
    }

    public function create()
    {
        Middleware::auth();
        Middleware::isAdmin();

        $errors = $_SESSION['errors'] ?? [];
        unset($_SESSION['errors']);

        require __DIR__ . '/../../views/clients/create.php';
    }

    public function store()
    {
        Middleware::auth();
        Middleware::isAdmin();
        Security::verifyCsrfOrAbort($_POST['csrf_token'] ?? null, '/clients/create');

        $errors = ClientService::validate($_POST);

        $recaptcha = $_POST['g-recaptcha-response'] ?? '';
        $secret = $_ENV['RECAPTCHA_SECRET_KEY'] ?? '';
        $secretConfigured = !empty($secret) && strpos($secret, 'seu_') !== 0;

        if (!$secretConfigured) {
            $errors[] = 'Configure a chave secreta do reCAPTCHA no arquivo .env.';
        } elseif (!$recaptcha) {
            $errors[] = 'Confirme o reCAPTCHA antes de salvar.';
        } else {
            $response = $this->verifyRecaptcha($secret, $recaptcha);

            if ($response) {
                $result = json_decode($response, true);

                if (empty($result['success'])) {
                    $errorCodes = $result['error-codes'] ?? [];
                    $details = !empty($errorCodes) ? ' (' . implode(', ', $errorCodes) . ')' : '';
                    $errors[] = 'reCAPTCHA invalido' . $details . '.';
                }
            } else {
                $errors[] = 'Erro ao validar reCAPTCHA.';
            }
        }

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            header("Location: /clients/create");
            exit;
        }

        Client::create($_POST);

        header("Location: /clients");
        exit;
    }

    public function edit()
    {
        Middleware::auth();
        Middleware::isAdmin();

        $id = Security::getValidInt($_GET['id'] ?? null);
        if ($id === null) {
            header("Location: /clients");
            exit;
        }

        $client = Client::find($id);
        if (!$client) {
            header("Location: /clients");
            exit;
        }

        $errors = $_SESSION['errors'] ?? [];
        unset($_SESSION['errors']);

        require __DIR__ . '/../../views/clients/edit.php';
    }

    public function update()
    {
        Middleware::auth();
        Middleware::isAdmin();
        Security::verifyCsrfOrAbort($_POST['csrf_token'] ?? null, '/clients');

        $_POST['id'] = Security::getValidInt($_POST['id'] ?? null);
        if ($_POST['id'] === null) {
            header("Location: /clients");
            exit;
        }

        $errors = ClientService::validate($_POST);

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            header("Location: /clients/edit?id=" . $_POST['id']);
            exit;
        }

        Client::update($_POST);

        header("Location: /clients");
        exit;
    }

    public function delete()
    {
        Middleware::auth();
        Middleware::isAdmin();
        Security::verifyCsrfOrAbort($_POST['csrf_token'] ?? null, '/clients');

        $id = Security::getValidInt($_POST['id'] ?? null);
        if ($id === null) {
            header("Location: /clients");
            exit;
        }

        Client::delete($id);

        header("Location: /clients");
        exit;
    }

    private function verifyRecaptcha(string $secret, string $recaptcha)
    {
        $payload = http_build_query([
            'secret' => $secret,
            'response' => $recaptcha,
        ]);

        if (function_exists('curl_init')) {
            $ch = curl_init('https://www.google.com/recaptcha/api/siteverify');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
            $result = curl_exec($ch);
            curl_close($ch);

            return $result;
        }

        $context = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => "Content-type: application/x-www-form-urlencoded\r\n",
                'content' => $payload,
            ],
        ]);

        return @file_get_contents('https://www.google.com/recaptcha/api/siteverify', false, $context);
    }
}
