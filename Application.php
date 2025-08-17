<?php
class Application {
    public $container;
    public function __construct($basePath) {
        $this->container = new Container();

        (new AppServiceProvider())->register($this->container);
        (new DatabaseServiceProvider())->register($this->container);
    }
}