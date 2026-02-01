<?php

namespace PHP30\Controllers;

use PHP30\Models\User;
use PHP30\Services\SessionService;
use PHP30\Services\MailService;

class UserController extends SessionService
{
    public function login(array $data):void
    {
        //var_dump($data);

        if(!isset($data['username']))
        {
        	die ("Niste proslijedili username");
        }

        if (!isset($data['password']))
        {
        	die ("Niste proslijedli sifru");
        }


        $userModel = new User();
        if(!$userModel->userExists($data['username']))
        {
        	die ("Ovaj korisnik ne postoji");
        }

        $user = $userModel->getUserByUsername($data['username']);

        if(!password_verify($data['password'], $user['password']))
        {
        	die ("Sifre se ne podudaraju");
        }

        $this->setSession('user_id', $user['id'])->setSession('loggedIn',true);


        echo "Unijeli ste sve uspješno<br>";


    }


    public function register (array $data):void
	{

		if(!isset($data['username']))
        {
        	die ("Niste proslijedili username");
        }

        $userModel = new User();

        if($userModel->userExists($data['username']))
        {
        	die("Ovaj korisnik vec postoji");
        }


        if (!isset($data['password']))
        {
        	die ("Niste proslijedli sifru");
        }

        if($data['password'] !== $data['confirm_password'])
		{	
			die("Sifre se ne podudaraju");
		}

		$password = password_hash($data['password'], PASSWORD_DEFAULT);


		$userModel->addNewUser($data['username'], $password);

		echo "Registracija je uspjela<br>";

        $mailService = new MailService();
        $mailService->sendMail("Registracija uspjesna!", "Uspjesno ste se registrovali!! Dobro dosli na nasu platformu");



	}	

}