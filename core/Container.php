<?php
class Container {
    private $bindings = [];

    public function bind($abstract, $concrete) {
        $this->bindings[$abstract] = $concrete;
    }

    public function make($className) {
        if(isset($this->bindings[$className])){
            $concrete = $this->bindings[$className];
            return $concrete($this);
        }

        $reflector = new ReflectionClass($className);
        $constructor = $reflector->getConstructor();

        if(!$constructor || !$constructor->getParameters()) {
            return new $className;
        }

        $dependencies = [];
        foreach ($constructor->getParameters() as $param) {
            $depClass = $param->getClass();
            if($depClass) {
                $dependencies[] = $this->make($depClass->name);
            }
        }

        return $reflector->newInstanceArgs($dependencies);
    }

}