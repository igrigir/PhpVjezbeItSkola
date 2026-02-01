<?php

require_once "vendor/autoload.php";

use PHP30\Controllers\UserController;

$dotenv = \Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_POST['login'])) {

    $userController = new UserController();
    $userController->login($_POST);
}

if(isset($_POST['register']))
{
	$userController = new UserController();

	$userController->register($_POST);
}

