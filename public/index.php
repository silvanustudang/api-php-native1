<?php
use Src\Router;
use Src\Controllers\UserController;

require __DIR__ . '/../src/Router.php';
require __DIR__ . '/../src/Controllers/UserController.php';

$router = new Router();
$userController = new UserController();

// Route untuk menampilkan semua user
$router->add('GET', '/api/v1/users', [$userController, 'index']);

// Route untuk menampilkan user berdasarkan ID (contoh ID = 1)
$router->add('GET', '/api/v1/users/1', fn() => $userController->show(1));

$router->run();
