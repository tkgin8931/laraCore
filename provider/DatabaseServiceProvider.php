<?php
require_once 'ServiceProvider.php';
require_once '../core/Database.php';

class DatabaseServiceProvider extends ServiceProvider {
    public function register($container) {

        $dbConfig = include '../config/database.php';

        $container->bind('db',function($c) use($dbConfig) {

            $dsn = sprintf(
                "mysql:host=***",
                $dbConfig['host'],
                $dbConfig['database'],
                $dbConfig['port'],
                $dbConfig['charset']
            );

            $pdo = new PDO (
                $dsn,
                $dbConfig['user'],
                $dbConfig['password'],
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
            return $pdo;
        });
    }

    public function boot($container){}
}