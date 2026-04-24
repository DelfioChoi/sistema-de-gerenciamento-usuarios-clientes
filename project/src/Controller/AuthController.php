<?php

namespace App\Controller;

use App\Core\Auth;
use App\Core\Security;

class AuthController
{

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCsrfOrAbort($_POST['csrf_token'] ?? null, '/login');

            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $result = Auth::attemptLogin($email, $password);

            if (!empty($result['success'])) {
                unset($_SESSION['old']['login_email']);
                header("Location: /dashboard");
                exit;
            }

            $_SESSION['flash'] = [
                'type' => 'error',
                'message' => $result['message'] ?? 'Nao foi possivel entrar.',
            ];
            $_SESSION['old']['login_email'] = $email;

            header("Location: /login");
            exit;
        }

        $flash = $_SESSION['flash'] ?? null;
        $oldEmail = $_SESSION['old']['login_email'] ?? '';

        unset($_SESSION['flash'], $_SESSION['old']['login_email']);

        require __DIR__ . '/../../views/login.php';
    }

    public function logout()
    {
        Auth::logout();
        header("Location: /");
    }
}
