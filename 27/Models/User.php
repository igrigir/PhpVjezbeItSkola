<?php

require_once __DIR__ . "/DB.php";

class User extends DB {

    public function userExists(string $username): bool
    {
        $stmt = $this->db->prepare("SELECT 1 FROM users WHERE username = :name LIMIT 1");
        $stmt->bindParam(":name", $username, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->rowCount() >= 1;

    }


    public function create(string $username, string $password): void
    {
    	$stmt=$this->db->prepare("INSERT INTO users (username, password) VALUES (:name, :password)");
    	$stmt->bindParam(':name', $username);
    	$stmt->bindParam(':password', $password);
    	$stmt->execute();


    }


	public function getAll(): array
	{
	    $stmt = $this->db->prepare("SELECT id, username FROM users ORDER BY id DESC");
	    $stmt->execute();

	    return $stmt->fetchAll(PDO::FETCH_ASSOC);
	}

}
