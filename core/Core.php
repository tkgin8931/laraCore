<?php
require_once 'Router.php';

class Core {
    public function run() {
        require_once '../router/web.php';

        $router = new Router();
        $routeInfo = $router->resolve($_SERVER['REQUEST_URI']);

        if($routerInfo) {
            $controllerName = $routeInfo['controller'];
            $actionName = $routeInfo['action'];

            require_once "../app/Controllers/{$controllerName}.php";
            
            $container = new Container();
            $controller = $container->make($controllerName);
            $controller->$actionName();
        } else {
            echo "404 NOT FOUND";
        }
    }
}