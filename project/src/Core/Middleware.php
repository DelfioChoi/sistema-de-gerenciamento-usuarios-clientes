<?php

namespace App\Core;

class Middleware
{

    public static function auth()
    {
        if (($_SESSION['user'] ?? null) === null) {
            header("Location: /login");
            exit;
        }
    }

    public static function isAdmin()
    {
        if (strtolower($_SESSION['user']['role'] ?? '') !== 'admin') {
            die('Acesso negado');
        }
    }
}
