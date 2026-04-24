<?php

class Database
{
    public static function connect()
    {
        $host = $_ENV['DB_HOST'] ?? 'db';
        $database = $_ENV['DB_DATABASE'] ?? 'app_db';
        $username = $_ENV['DB_USERNAME'] ?? 'app_user';
        $password = $_ENV['DB_PASSWORD'] ?? 'secret';

        return new PDO(
            "pgsql:host={$host};dbname={$database}",
            $username,
            $password,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
            ]
        );
    }
}
