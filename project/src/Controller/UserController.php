<?php

namespace App\Controller;

use App\Core\Middleware;
use App\Core\Security;
use App\Model\User;
use App\Service\UserService;

class UserController
{

    public function index()
    {
        Middleware::auth();

        $filters = [
            'search' => trim($_GET['search'] ?? ''),
            'status' => $_GET['status'] ?? '',
            'role' => $_GET['role'] ?? '',
        ];

        $sort = $_GET['sort'] ?? 'id';
        $direction = $_GET['direction'] ?? 'asc';
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 20;
        $totalUsers = User::count($filters);
        $totalPages = max(1, (int) ceil($totalUsers / $perPage));
        $page = min($page, $totalPages);

        $users = User::allWithPagination($page, $perPage, $filters, $sort, $direction);

        require __DIR__ . '/../../views/users/index.php';
    }

    public function create()
    {
        Middleware::auth();
        Middleware::isAdmin();

        $errors = $_SESSION['errors'] ?? [];
        unset($_SESSION['errors']);

        require __DIR__ . '/../../views/users/create.php';
    }

    public function store()
    {
        Middleware::auth();
        Middleware::isAdmin();
        Security::verifyCsrfOrAbort($_POST['csrf_token'] ?? null, '/users/create');

        $errors = UserService::validate($_POST);

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            header("Location: /users/create");
            exit;
        }

        User::create($_POST);

        header("Location: /users");
        exit;
    }

    public function edit()
    {
        Middleware::auth();
        Middleware::isAdmin();

        $id = Security::getValidInt($_GET['id'] ?? null);
        if ($id === null) {
            header("Location: /users");
            exit;
        }

        $user = User::findWithRole($id);
        if (!$user) {
            header("Location: /users");
            exit;
        }

        $errors = $_SESSION['errors'] ?? [];
        unset($_SESSION['errors']);

        require __DIR__ . '/../../views/users/edit.php';
    }

    public function update()
    {
        Middleware::auth();
        Middleware::isAdmin();
        Security::verifyCsrfOrAbort($_POST['csrf_token'] ?? null, '/users');

        $_POST['id'] = Security::getValidInt($_POST['id'] ?? null);
        if ($_POST['id'] === null) {
            header("Location: /users");
            exit;
        }

        $errors = UserService::validate($_POST);

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            header("Location: /users/edit?id=" . $_POST['id']);
            exit;
        }

        User::update($_POST);

        header("Location: /users");
        exit;
    }

    public function delete()
    {
        Middleware::auth();
        Middleware::isAdmin();
        Security::verifyCsrfOrAbort($_POST['csrf_token'] ?? null, '/users');

        $id = Security::getValidInt($_POST['id'] ?? null);
        if ($id === null) {
            header("Location: /users");
            exit;
        }

        User::delete($id);

        header("Location: /users");
        exit;
    }
}
