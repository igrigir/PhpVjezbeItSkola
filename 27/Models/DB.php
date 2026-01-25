<?php


class DB {

	public $db;

	public function __construct()
	{
		$this->db = new PDO("mysql:host=localhost;dbname=php23", "root","");
	}


}

