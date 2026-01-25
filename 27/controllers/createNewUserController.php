<?php


//var_dump($_POST);


if(!isset($_POST['username']) || !isset($_POST['password'])){
	die("Username ili password nisu uneseni");
}


require_once "../models/User.php";

$user = new User();
$user->userExists($_POST['username']);


if($user->userExists($_POST['username']))
{
	die("Ovaj korisnik već postoji");

}

$user->create($_POST['username'] , $_POST['password']);

header("Location: ../info.php?created=1");
exit;

