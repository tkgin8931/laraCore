<?php
require_once 'ServiceProvider.php';
require_once '../core/Config.php';

class AppServiceProvider extends ServiceProvider {
    public function register($container)
    {
        $container->bind('config',function() {
            return include '../config/app.php';
        });        
    }
}