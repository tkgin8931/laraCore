<?php
require_once '../core/Core.php';
require_once '../Kernel.php';
require_once '../Application.php';

$app = new Application(__DIR__);
$kernel = new Kernel($app);
$kernel->handle();