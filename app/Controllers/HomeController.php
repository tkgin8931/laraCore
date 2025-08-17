<?php
require_once '../Models/SampleModel.php';

class HomeController {
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function index() {
        echo $this->userService->getUserName();
    }
}