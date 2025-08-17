<?php
class Kernel {
    protected $app;
    public function __construct($app)
    {
        $this->app = $app;        
    }
    
    public function handle() {
        require_once '../core/Core.php';
        $core = new Core($this->app->container);
        $core->run();
    }
}