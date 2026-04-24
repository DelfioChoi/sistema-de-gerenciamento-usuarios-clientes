<?php

namespace App\Controller;

use App\Core\Middleware;
use App\Model\Client;

class DashboardController
{
    public function index()
    {
        Middleware::auth();

        $totalClients = Client::count();
        $activeClients = Client::countActive();
        $recentClients = Client::latest(5);

        require __DIR__ . '/../../views/dashboard.php';
    }
}
